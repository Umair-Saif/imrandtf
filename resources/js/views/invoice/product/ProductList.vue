<template>
    <div class="content-wrapper">
        <app-breadcrumb :page-title="$t('product_list')">
            <template #breadcrumb-actions>
                <button v-if="canAccess('create_products')" @click.prevent="isModalActive = true"
                    class="btn btn-primary text-white">
                    {{ $t('add_product') }}
                </button>
            </template>
        </app-breadcrumb>

        <app-datatable :id="tableId" :options="options" @action="actionTiger" />

        <product-modal v-if="isModalActive" :table-id="tableId" modal-id="product-modal" :selected-url="selectedData"
            @close="closeModal" />

        <unload-operation-modal v-if="isUnloadModalActive" :table-id="tableId" modal-id="product-unload-modal"
            :initial-data="unloadFormData" @close="closeUnloadModal" />

        <app-delete-modal v-if="isDeleteModal" :table-id="tableId" :selected-url="deleteUrl" @cancelled="cancelled" />

    </div>
</template>

<script setup>
import { ref } from "vue";
import { useI18n } from "vue-i18n";
import { PRODUCT_EXPORT, PRODUCTS, SELECTED_BRAND, SELECTED_CATEGORY,SELECTED_BATCHES, SELECTED_UNITS, SELECTED_PRODUCT, SELECTED_PALLETS } from "@services/endpoints/invoice";
import ProductModal from "@/invoice/product/ProductModal.vue";
import UnloadOperationModal from "@/invoice/unload/UnloadOperationModal.vue";
import { useOpenModal } from "@/core/global/composable/modal/useOpenModal";
import { useDeleteModal } from "@/core/global/composable/modal/useDeleteModal";
import { numberWithCurrencySymbol } from "@utilities/helpers";
import usePermission from '@/core/global/composable/usePermission';
import Axios from "@services/axios";

const { canAccess } = usePermission();
const { t } = useI18n();
const tableId = ref('product-table');
const isUnloadModalActive = ref(false);
const unloadFormData = ref({});

const options = ref({
    url: PRODUCTS,
    pageSize: 5,
    rowLimit: 10,
    orderBy: 'desc',
    showGridView: false,
    actionType: 'dropdown',
    paginationType: 'pagination',
    enableRowSelect: false,
    enableBulkSelect: false,
    showSearch: true,
    showFilter: true,
    exportPermission: canAccess('product_export'),
    exportData: () => productExport(),
    columns: [
        // { title: t('name'), type: 'text', key: 'name' },
        // { title: t('price'), type: 'object', key: 'price', modifier: price => numberWithCurrencySymbol(price) },
        // { title: t('code'), type: 'text', key: 'code' },
        // { title: t('unit'), type: 'object', key: 'unit', modifier: unit => unit ? unit.name : '-' },
        // { title: t('category'), type: 'object', key: 'category', modifier: category => category ? category.name : '-' },
        // { title: t('ID PALLET'), type: 'text', key: 'pallet_id' },
        {
            title: t('ID PALLET'),
            type: 'text',
            key: 'pallet_id',
            modifier: pallet_id => pallet_id ? `Pallet #${pallet_id}` : '-'
        },


        { title: t('Description'), type: 'text', key: 'description' },
        { title: t('Owner Goods'), type: 'text', key: 'owner_of_goods' },

        // { title: t('DDT Date'), type: 'text', key: 'ddt_date' },
        { title: t('batch_number'), type: 'text', key: 'batch_number' },
        { title: t('Expiration Date'), type: 'text', key: 'expiration_date' },
        { title: t('quantity(kg)'), type: 'text', key: 'quantity_kg' },
        { title: t('residual_quantity_kg'), type: 'text', key: 'residual_quantity_kg' },
        { title: t('No.Colli'), type: 'text', key: 'num_colli' },
        { title: t('ddt_entry'), type: 'text', key: 'ddt_entry' },
        { title: t('warehouse'), type: 'text', key: 'warehouse' },
        { title: t('action'), type: 'action', align: 'right' },
    ],
    filters: [
        // {
        //     label: t('category'),
        //     type: 'advance-search-select',
        //     key: 'category',
        //     listKeyField: 'id',
        //     listValueField: 'name',
        //     rowPerLoad: 10,
        //     fetchUrl: `${SELECTED_CATEGORY}?type=category`,
        //     permission: true
        // },
        // {
        //     type: 'advance-search-select',
        //     key: 'unit',
        //     label: t('unit'),
        //     listKeyField: 'id',
        //     listValueField: 'name',
        //     rowPerLoad: 10,
        //     fetchUrl: `${SELECTED_UNITS}`,
        //     permission: true,
        // },
        {
            type: 'advance-search-select',
            key: 'pallet_id',
            label: t('ID PALLET'),
            listKeyField: 'id',
            listValueField: 'label',
            rowPerLoad: 10,
            fetchUrl: SELECTED_PALLETS,

            permission: true,
        },
        {
            type: 'advance-search-select',
            key: 'batch_id',
            label: t('Batch ID'),
            listKeyField: 'id',
            listValueField: 'label',
            rowPerLoad: 10,
            fetchUrl: SELECTED_BATCHES,
            permission: true,
            transformValue: (val) => encodeURIComponent(val),
        },
    ],
    actions: [
        { title: t('unload'), type: 'unload', icon: 'bi bi-box-arrow-right', modifier: row => canAccess("create_unload_operations") && Number(row.residual_quantity_kg ?? 0) > 0 },
        { title: t('edit'), type: 'edit', icon: 'bi bi-pencil-square', modifier: () => canAccess("update_products") },
        { title: t('delete'), type: 'delete', icon: 'bi bi-trash3', modifier: () => canAccess("delete_products") },
    ],
});

const { isModalActive, selectedData, closeModal } = useOpenModal();
const { deleteUrl, isDeleteModal, cancelled } = useDeleteModal();
const closeUnloadModal = () => {
    isUnloadModalActive.value = false;
    unloadFormData.value = {};
};

const actionTiger = (row, action) => {
    if (action.type === 'unload') {
        unloadFormData.value = {
            pallet_id: row.pallet_id ?? '',
            batch_id: row.batch_number ?? row.batch_id ?? '',
            owner_of_goods: row.owner_of_goods ?? '',
            customer_recipient_of_goods: '',
            ddt_of_exit: '',
            ddt_date: '',
            current_quantity_kg: row.residual_quantity_kg ?? row.quantity_kg ?? '',
            current_num_colli: '',
        };
        isUnloadModalActive.value = true;
    } else if (action.type === 'edit') {
        isModalActive.value = true;
        selectedData.value = `${PRODUCTS}/${row.id}`;
    } else if (action.type === 'delete') {
        isDeleteModal.value = true;
        deleteUrl.value = `${PRODUCTS}/${row.id}`;
    }
};

const productExport = () => {
    Axios.get(PRODUCT_EXPORT, { responseType: 'arraybuffer' }).then((response) => {
        let fileURL = window.URL.createObjectURL(new Blob([response.data]));
        let fileLink = document.createElement('a');
        fileLink.href = fileURL;
        fileLink.setAttribute('download', 'products_export.xlsx');
        document.body.appendChild(fileLink);
        fileLink.click();
    });
};
</script>
