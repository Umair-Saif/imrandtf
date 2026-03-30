<template>
    <div class="content-wrapper">
        <app-breadcrumb :page-title="$t('Movements')">
            <template #breadcrumb-actions>

            </template>
        </app-breadcrumb>

        <app-datatable :id="tableId" :options="options" @action="handleAction" />

        <unload-operation-modal v-if="isModalActive" :table-id="tableId" modal-id="unload-operation-modal"
            :selected-url="selectedData" @close="closeModal" />

        <app-delete-modal v-if="isDeleteModal" :table-id="tableId" :selected-url="deleteUrl" @cancelled="cancelled" />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { UNLOAD_OPERATIONS, UNLOAD_EXPORT, SELECTED_PALLETS, SELECTED_BATCHES } from '@services/endpoints/invoice';
import { MOVEMENTS } from "@services/endpoints/invoice";
import UnloadOperationModal from '@/invoice/unload/UnloadOperationModal.vue';
import { useOpenModal } from '@/core/global/composable/modal/useOpenModal';
import { useDeleteModal } from '@/core/global/composable/modal/useDeleteModal';
import usePermission from '@/core/global/composable/usePermission';
import { formatDateToLocal } from '@utilities/helpers';



const { canAccess } = usePermission();
const { t } = useI18n();

const tableId = ref('unload-operation-table');

const options = ref({
    url: UNLOAD_OPERATIONS,
    pageSize: 10,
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
    exportData: () => unloadExport(),
    columns: [



        { title: t('Customer Name'), type: 'text', key: 'unloaded_by' },
        { title: t('Owner of Goods'), type: 'text', key: 'owner_of_goods' },
    { title: t('Customer Recipient of Goods'), type: 'text', key: 'customer_recipient_of_goods' },
        {
            title: t('ID PALLET'),
            type: 'text',
            key: 'pallet_id',
            modifier: pallet_id => pallet_id ? `Pallet #${pallet_id}` : '-'
        },

        { title: t('Batch ID'), type: 'text', key: 'batch_id' },

        { title: t('DDT Date'), type: 'text', key: 'ddt_date' },
        { title: t('Number of Colli'), type: 'text', key: 'current_num_colli' },
        { title: t('Quantity (Kg)'), type: 'text', key: 'current_quantity_kg' },
        { title: t('Remaning of Colli'), type: 'text', key: 'remaning_num_colli' },
        { title: t('Remaning of Quantity (Kg)'), type: 'text', key: 'remaning_quantity_kg' },
        { title: t('Total Number of Colli'), type: 'text', key: 'totall_num_colli' },
        { title: t('Total Quantity (Kg)'), type: 'text', key: 'totall_quantity_kg' },



    ],


    filters: [
        {
            type: 'advance-search-select',
            key: 'pallet_id',
            label: t('ID PALLET'),
            listKeyField: 'id',
            listValueField: 'label',
            rowPerLoad: 10,
            fetchUrl: SELECTED_PALLETS,
            permission: true,
            transformValue: (val) => encodeURIComponent(val),
        },
        // {
        //     type: 'advance-search-select',
        //     key: 'batch_id',
        //     label: t('Batch ID'),
        //     listKeyField: 'id',
        //     listValueField: 'label',
        //     rowPerLoad: 10,
        //     fetchUrl: SELECTED_BATCHES,
        //     permission: true,
        //     transformValue: (val) => encodeURIComponent(val),
        // },
    ],



});

const { isModalActive, selectedData, closeModal } = useOpenModal();
const { deleteUrl, isDeleteModal, cancelled } = useDeleteModal();

const handleAction = (row, action) => {
    if (action.type === 'edit') {
        isModalActive.value = true;
        selectedData.value = `${UNLOAD_OPERATIONS}/${row.id}`;
    } else if (action.type === 'delete') {
        isDeleteModal.value = true;
        deleteUrl.value = `${UNLOAD_OPERATIONS}/${row.id}`;
    }
};


import axios from 'axios';

const unloadExport = async () => {
    try {
        const response = await axios.get(UNLOAD_EXPORT, {
            responseType: 'blob', // 👈 important
        });

        const blob = new Blob([response.data], { type: 'text/csv;charset=utf-8;' });
        const url = window.URL.createObjectURL(blob);

        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'unload_operations.csv');
        document.body.appendChild(link);
        link.click();

        // Cleanup
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);
    } catch (err) {
        console.error('Export failed', err);
    }
};




</script>
