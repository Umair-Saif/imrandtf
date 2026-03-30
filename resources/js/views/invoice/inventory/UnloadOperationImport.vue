<template>
    <div class="content-wrapper">
        <app-breadcrumb :page-title="$t('unload_operation_import')"/>
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="top-info">
                    <h5>The field labels marked with * are required input fields</h5>
                    <p class="m-0 mt-3">The correct column order is (owner_of_goods*, pallet_id*, batch_id*, ddt_of_exit*, ddt_date*, totall_num_colli*, totall_quantity_kg*) and you must follow this.</p>
                </div>
            </div>

            <div class="mb-4">
                <p>We would like to provide you a sample .XLS file <a href="" @click.prevent="sampleDownload">Download
                    Sample File</a></p>
                <app-input type="multi-image-uploader"
                           id="multi-image-upload-unload-modal"
                           :max-length="1"
                           :after-upload-success="afterUploadSuccess"
                           @changeFile="filesSelected"
                           :errors="$errors(errors, 'files')"/>
                <small class="text-danger" v-if="errors.missing_field">{{ errors.missing_field }}</small>
                <small class="text-danger" v-if="errors.missing_fields">{{ errors.missing_fields }}</small>
            </div>

            <div class="row mt-3">
                <div class="col-12 d-flex gap-3">
                    <button class="btn btn-primary"
                            @click.prevent="submit()">
                        <app-button-loader v-if="preloader"/>
                        {{ $t("submit") }}
                    </button>
                </div>
            </div>

            <div v-if="uploadResponse.stat">
                <CSVUploadStateItem
                    type="success"
                    :label="$t('successful_rows')"
                    :count="uploadResponse.stat?.success_count"
                    :amount="uploadResponse.stat?.success_rate"
                    :max-amount="100"
                />
                <CSVUploadStateItem
                    type="warning"
                    :label="$t('unsuccessful_rows')"
                    :count="uploadResponse.stat?.failed_count"
                    :amount="uploadResponse.stat?.failed_rate"
                    :max-amount="100"
                />
                <CSVUploadStateItem
                    type="danger"
                    :label="$t('errors_found')"
                    :count="uploadResponse.stat?.error_count"
                    :amount="uploadResponse.stat?.error_rate"
                    :max-amount="100"
                />
                <p class="my-1 text-gray-700 fw-semibold">
                    {{ $t("download") }}
                    <a :href="urlGenerator(uploadResponse.stat.path_to_file)">
                        import_unload_operations.xls
                    </a>
                    {{ $t('and_after_fixing_the_errors_re_upload') }}
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref} from 'vue';
import Axios from "@services/axios";
import {useToast} from "vue-toastification";
import {urlGenerator} from "@utilities/urlGenerator";
import CSVUploadStateItem from "@/invoice/import/CsvUploadStateItem.vue";
import {UNLOAD_OPERATION_IMPORT} from "@services/endpoints/invoice";

const toast = useToast();
const attachments = ref([]);
const uploadResponse = ref({});
const errors = ref({});

const filesSelected = (files) => {
    attachments.value = files;
};

const preloader = ref(false);
const afterUploadSuccess = ref(false);

const submit = () => {
    preloader.value = true;
    let formData = new FormData();
    errors.value = {};
    attachments.value.forEach(attachment => {
        formData.append('files', attachment);
    });

    Axios.post(UNLOAD_OPERATION_IMPORT, formData, {
        headers: {'Content-Type': 'multipart/form-data'}
    }).then(({data}) => {
        toast.success(data?.message);
        afterUploadSuccess.value = true;
        uploadResponse.value = data;
        preloader.value = false;
    }).catch(({response}) => {
        if (response?.data?.errors) {
            errors.value = response.data.errors;
        }
        preloader.value = false;
    });
};

const sampleDownload = () => {
    const sampleData = [
        {
            'owner_of_goods': 'Sample Company',
            'pallet_id': '1001',
            'batch_id': 'BATCH001',
            'ddt_of_exit': 'DDT001',
            'ddt_date': '2024-01-15',
            'totall_num_colli': '50',
            'totall_quantity_kg': '1000'
        }
    ];

    const worksheet = XLSX.utils.json_to_sheet(sampleData);
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, "Unload Operations");
    
    XLSX.writeFile(workbook, "sample_unload_operations.xls");
};
</script>

