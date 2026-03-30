<template>
    <app-modal :modal-id="modalId" :title="selectedUrl ? $t('update_product') : $t('add_product')" modal-size="large"
        :preloader="preloader" @submit="submit" @close="closeModal">
        <template v-slot:body>
            <app-loader v-if="pageLoader"></app-loader>
            <form v-else>
                <div class="mb-4">
                    <app-input type="text" id="name" :label="$t('name')" label-required :placeholder="$t('name')"
                        v-model="formData.name" :errors="$errors(errors, 'name')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="number" id="price" :label="$t('price')"  :placeholder="$t('price')"
                        v-model="formData.price" :errors="$errors(errors, 'price')" />
                </div> -->
                <!-- <div class="mb-4">
                    <app-input type="text" id="code" :label="$t('code')" :placeholder="$t('code')"
                        v-model="formData.code" :errors="$errors(errors, 'code')" />
                </div> -->

                <div class="mb-4">
                    <app-input type="advance-search-select" id="units" :label="$t('unit')" listValueField="name"
                        list-key-field="id" v-model="formData.unit_id" :loading-length="10" :fetch-url="SELECTED_UNITS"
                        :choose-label="$t('choose_a_unit')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="advance-search-select" id="categories" :label="$t('category')"
                        listValueField="name" list-key-field="id" v-model="formData.category_id" :loading-length="10"
                        :fetch-url="SELECTED_CATEGORY" :choose-label="$t('choose_a_category')" />
                </div> -->
                <div class="mb-4">
                    <app-input type="textarea" id="description" :label="$t('description')"
                        v-model="formData.description" :errors="$errors(errors, 'description')" />
                </div>
                <div class="mb-4">
                    <app-input type="number" id="net_weight" :label="$t('Net Weight')" :placeholder="$t('Net Weight')"
                        v-model="formData.net_weight" :errors="$errors(errors, 'net_weight')" />
                </div>
                <div class="mb-4">
                    <app-input type="number" id="gross_weight" :label="$t('Gross Weight')"
                        :placeholder="$t('Gross Weight')" v-model="formData.gross_weight"
                        :errors="$errors(errors, 'gross_weight')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="batch_number" :label="$t('Batch Number')"
                        :placeholder="$t('Batch Number')" v-model="formData.batch_number"
                        :errors="$errors(errors, 'batch_number')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="expiration_date" :label="$t('Expiration Date')" placeholder="dd/mm/yyyy"
                        v-model="formData.expiration_date" :errors="$errors(errors, 'expiration_date')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="text" id="expiration_date_date" :label="$t('Expiration Date')"
                        :placeholder="$t('Expiration Date')" v-model="formData.expiration_date"
                        :errors="$errors(errors, 'expiration_date')" />
                </div> -->
                <div class="mb-4">
                    <app-input type="text" id="packaging_type" :label="$t('Packaging Type')"
                        :placeholder="$t('Packaging Type')" v-model="formData.packaging_type"
                        :errors="$errors(errors, 'packaging_type')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="transport_temperature" :label="$t('Transport Temperature')"
                        :placeholder="$t('Transport_temperature')" v-model="formData.transport_temperature"
                        :errors="$errors(errors, 'transport_temperature')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="text" id="origin_certifications" :label="$t('Origin Certifications')"
                        :placeholder="$t('Origin Certifications')" v-model="formData.origin_certifications"
                        :errors="$errors(errors, 'origin_certifications')" />
                </div> -->
                <div class="mb-4">
                    <app-input type="textarea" id="special_notes" :label="$t('Special Notes')"
                        :placeholder="$t('Special Notes')" v-model="formData.special_notes"
                        :errors="$errors(errors, 'special notes')" />
                </div>

                <div class="mb-4">
                    <app-input type="text" id="owner_of_goods" :label="$t('Owner of Goods')"
                        :placeholder="$t('Owner of Goods')" v-model="formData.owner_of_goods"
                        :errors="$errors(errors, 'owner_of_goods')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="ddt_entry" :label="$t('DDT of Entry')" :placeholder="$t('DDT of Entry')"
                        v-model="formData.ddt_entry" :errors="$errors(errors, 'ddt_entry')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="text" id="ddt_date" :label="$t('DDT of Entry')" :placeholder="$t('DDT of Entry')"
                        v-model="formData.ddt_date" :errors="$errors(errors, 'ddt_date')" />
                </div> -->
                <div class="mb-4">
                    <app-input type="text" id="ddt_date" :label="$t('DDT Date')" placeholder="dd/mm/yyyy"
                        v-model="formData.ddt_date" :errors="$errors(errors, 'ddt_date')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="text" id="ddt_date_text" :label="$t('DDT Date')"
                        :placeholder="$t('DDT of Entry e.g. 09/09/2025')" v-model="formData.ddt_date_text"
                        :errors="$errors(errors, 'ddt_date_text')" />
                </div> -->

                <div class="mb-4">
                    <app-input type="text" id="warehouse" :label="$t('Warehouse / Depot')"
                        :placeholder="$t('Warehouse / Depot')" v-model="formData.warehouse"
                        :errors="$errors(errors, 'warehouse')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="reference_item" :label="$t('Reference / Item')"
                        :placeholder="$t('Reference / Item')" v-model="formData.reference_item"
                        :errors="$errors(errors, 'reference_item')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="temperature" :label="$t('Temperature')" :placeholder="$t('Temperature')"
                        v-model="formData.temperature" :errors="$errors(errors, 'temperature')" />
                </div>
                <!-- <div class="mb-4">
                    <app-input type="text" id="unit_of_measure" :label="$t('Unit of Measure (kg and colli)')"
                        :placeholder="$t('Unit of Measure')" v-model="formData.unit_of_measure"
                        :errors="$errors(errors, 'unit_of_measure')" />
                </div> -->
                <div class="mb-4">
                    <app-input type="number" id="quantity_kg" :label="$t('Quantity (Kg)')"
                        :placeholder="$t('Quantity (Kg)')" v-model="formData.quantity_kg"
                        :errors="$errors(errors, 'quantity_kg')" />
                </div>
                <div class="mb-4">
                    <app-input type="number" id="residual_quantity_kg" :label="$t('residual_quantity_kg')"
                        :placeholder="$t('residual_quantity_kg')" v-model="formData.residual_quantity_kg"
                        :errors="$errors(errors, 'residual_quantity_kg')" />
                </div>
                <div class="mb-4">
                    <app-input type="number" id="num_colli" :label="$t('Number of Colli')"
                        :placeholder="$t('Number of Colli')" v-model="formData.num_colli"
                        :errors="$errors(errors, 'num_colli')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="format" :label="$t('Format')" :placeholder="$t('Format')"
                        v-model="formData.format" :errors="$errors(errors, 'format')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="pallet_id" :label="$t('ID PALLET')" :placeholder="$t('ID PALLET')"
                        v-model="formData.pallet_id" :errors="$errors(errors, 'pallet_id')" />
                </div>


            </form>
        </template>
    </app-modal>
</template>

<script setup>
import { watch } from "vue";
import { useSubmitForm } from "@/core/global/composable/modal/useSubmitForm";
import { SELECTED_UNITS, SELECTED_CATEGORY, PRODUCTS } from "@services/endpoints/invoice";

const props = defineProps({
    modalId: String,
    tableId: String,
    selectedUrl: String,
});

const emit = defineEmits(['close']);
const { preloader, pageLoader, formData, errors, save, closeModal } = useSubmitForm(props, emit);

watch(
    () => formData.value.quantity_kg,
    (value) => {
        if (!props.selectedUrl && (formData.value.residual_quantity_kg === undefined || formData.value.residual_quantity_kg === null || formData.value.residual_quantity_kg === '')) {
            formData.value.residual_quantity_kg = value;
        }
    }
);

const submit = () => {
    // Format ddt_date (DATE field)
    // if (formData.value.ddt_date) {
    //     formData.value.ddt_date = new Date(formData.value.ddt_date).toISOString().split('T')[0]; // => 'YYYY-MM-DD'
    // }

    // Format expiration_date (DATETIME field)
    // if (formData.value.expiration_date) {
    //     formData.value.expiration_date = new Date(formData.value.expiration_date)
    //         .toISOString()
    //         .slice(0, 19)
    //         .replace('T', ' '); // => 'YYYY-MM-DD HH:MM:SS'
    // }

    save(props.selectedUrl ? props.selectedUrl : PRODUCTS, formData.value);
};
</script>
