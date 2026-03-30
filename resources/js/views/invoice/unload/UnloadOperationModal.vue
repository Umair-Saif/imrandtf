<template>
    <app-modal :modal-id="modalId" :title="selectedUrl ? $t('update_unload_operations') : $t('add_unload_operations')" modal-size="large"
        :preloader="preloader" @submit="submit" @close="closeModal">
        <template v-slot:body>
            <app-loader v-if="pageLoader"></app-loader>
            <form v-else>

                <div class="mb-4">
                    <app-input type="text" id="customer_recipient_of_goods" :label="$t('Customer Recipient of Goods')"
                        :placeholder="$t('Customer Recipient of Goods')" v-model="formData.customer_recipient_of_goods"
                        :errors="$errors(errors, 'customer_recipient_of_goods')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="batch_id" :label="$t('Batch ID')" :placeholder="$t('Batch ID')"
                        v-model="formData.batch_id" :errors="$errors(errors, 'batch_id')" />
                </div>

                <div class="mb-4">
                    <app-input type="text" id="owner_of_goods" :label="$t('Owner of Goods')"
                        :placeholder="$t('Owner of Goods')" v-model="formData.owner_of_goods"
                        :errors="$errors(errors, 'owner_of_goods')" />
                </div>
                <div class="mb-4">
                    <app-input type="text" id="ddt_of_exit" :label="$t('DDT of Exit')" :placeholder="$t('DDT of Exit')"
                        v-model="formData.ddt_of_exit" :errors="$errors(errors, 'ddt_of_exit')" />
                </div>
               
               <div class="mb-4">
                    <app-input type="text" id="ddt_date" :label="$t('DDT Date')" placeholder="dd/mm/yyyy"
                        v-model="formData.ddt_date" :errors="$errors(errors, 'ddt_date')" />
                </div>
               
                <div class="mb-4">
                    <app-input type="number" id="current_quantity_kg" :label="$t('Quantity (Kg)')"
                        :placeholder="$t('Quantity (Kg)')" v-model="formData.current_quantity_kg"
                        :errors="$errors(errors, 'current_quantity_kg')" />
                </div>
                <div class="mb-4">
                    <app-input type="number" id="current_num_colli" :label="$t('Number of Colli')"
                        :placeholder="$t('Number of Colli')" v-model="formData.current_num_colli"
                        :errors="$errors(errors, 'current_num_colli')" />
                </div>

                <div class="mb-4">
                    <app-input type="text" id="pallet_id" :label="$t('ID PALLET')" :placeholder="$t('ID PALLET')"
                        v-model="formData.pallet_id" :errors="$errors(errors, 'pallet_id')" />
                </div>
                <!-- <div class="mb-4">
  <label for="pallet_id" class="form-label">{{ $t('ID PALLET') }}</label>
  <select id="pallet_id" v-model="formData.pallet_id" class="form-select">
    <option value="" disabled>{{ $t('Select Pallet ID') }}</option>
    <option v-for="pallet in pallets" :key="pallet" :value="pallet">
  {{ pallet }}
</option>
  </select>
  <small v-if="errors.pallet_id" class="text-danger">{{ errors.pallet_id[0] }}</small>
</div> -->




            </form>
        </template>
    </app-modal>
</template>

<script setup>
import { onMounted } from "vue";
import { useSubmitForm } from "@/core/global/composable/modal/useSubmitForm";
import { UNLOAD_OPERATIONS } from "@services/endpoints/invoice";

const props = defineProps({
    modalId: String,
    tableId: String,
    selectedUrl: String,
    initialData: {
        type: Object,
        default: () => ({})
    },
});

const emit = defineEmits(['close']);
const { preloader, pageLoader, formData, errors, save, closeModal } = useSubmitForm(props, emit);

onMounted(() => {
    if (!props.selectedUrl && props.initialData && Object.keys(props.initialData).length) {
        formData.value = {
            ...props.initialData,
        };
    }
});

const submit = () => {
    // Format ddt_date (DATE field)
    // if (formData.value.ddt_date) {
    //     formData.value.ddt_date = new Date(formData.value.ddt_date).toISOString().split('T')[0]; // => 'YYYY-MM-DD'
    // }

    // // Format expiration_date (DATETIME field)
    // if (formData.value.expiration_date) {
    //     formData.value.expiration_date = new Date(formData.value.expiration_date)
    //         .toISOString()
    //         .slice(0, 19)
    //         .replace('T', ' '); // => 'YYYY-MM-DD HH:MM:SS'
    // }

    save(props.selectedUrl ? props.selectedUrl : UNLOAD_OPERATIONS, formData.value);
};

</script>


