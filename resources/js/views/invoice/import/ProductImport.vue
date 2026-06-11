<template>
    <div class="content-wrapper">
        <app-breadcrumb :page-title="$t('product_import')"/>
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="top-info">
                    <h5>The field labels marked with * are required input fields</h5>
                    <p class="m-0 mt-3">
    The correct column order is (ID Pallet*, Reference / Item*, Product Description*, Quantity (Kg)*, Batch ID*, Owner Goods*, Expiration Date*, DDT of Entry*, DDT Date*, Warehouse / Depot*) and you must follow this.
</p>

                </div>
            </div>

            <div class="mb-4">
                <p>We would like to provide you a sample .CSV file <a href="" @click.prevent="sampleDownload">Download
                    Sample File</a></p>
                <app-input type="multi-image-uploader"
                           id="multi-image-upload-expense-modal"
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
                        import_product.csv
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
import {PRODUCT_IMPORT} from "@services/endpoints/invoice";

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

    Axios.post(PRODUCT_IMPORT, formData, {
            headers: {'Content-Type': 'multipart/form-data'}
        }).then(({data}) => {
        toast.success(data?.message);
        afterUploadSuccess.value = true;
        uploadResponse.value = data;
    }).catch(({response}) => {
        uploadResponse.value = response.data;
        if (response.status === 422) {
            errors.value = response?.data?.errors;
        } else {
            errors.value = {};
            toast.error(response?.data?.message);
        }
    }).finally(() => preloader.value = false);
}

const sampleFileType = ref([]);
const sampleDownload = () => {
    let commas = "";
    let keys = [
        "ID Pallet",
        "Reference / Item",
        "Product Description",
        "Quantity (Kg)",
        "Batch ID",
        "Owner Goods",
        "Expiration Date",
        "DDT of Entry",
        "DDT Date",
        "Warehouse / Depot",

    ];

    if (sampleFileType.length) {
        keys = [];
        commas = ",".repeat(keys.slice(5).length);
    }

     downloadCSV(
        `${keys.join(",")}\n` +
        `PALLET-001,REF-001,Sample product description 1,100,BATCH-001,Company A,31/12/2029,DDT-ENTRY-001,15/03/2026,Warehouse 1\n` +
        `PALLET-002,REF-002,Sample product description 2,200,BATCH-002,Company B,15/01/2030,DDT-ENTRY-002,16/03/2026,Warehouse 2\n` +
        `PALLET-003,REF-003,Sample product description 3,300,BATCH-003,Company C,10/02/2030,DDT-ENTRY-003,17/03/2026,Warehouse 3\n`
    );
}

const downloadCSV = (csv) => {
    let e = document.createElement("a");
    e.href = "data:text/csv;charset=utf-8," + encodeURI(csv);
    e.target = "_blank";
    e.download = `import_product_sample.csv`;
    e.click();
}

</script>
