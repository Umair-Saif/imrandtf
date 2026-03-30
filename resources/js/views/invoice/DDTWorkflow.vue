<template>
  <div class="content-wrapper">
    <app-breadcrumb :page-title="$t('Transport DDT')">
      <template #breadcrumb-actions>
        <button class="btn btn-primary text-white d-flex align-items-center" @click="activeStep = 1">
          <i class="bi bi-plus-circle me-2"></i>
          {{ $t('Create DDT') }}
        </button>
      </template>
    </app-breadcrumb>

    <app-loader v-if="pageLoader"></app-loader>

    <!-- Step Navigation -->
    <div class="row mb-4" v-if="!pageLoader">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center">
                <div class="step-indicator me-3" :class="{ active: activeStep >= 1 }">
                  <i class="bi bi-file-earmark-text"></i>
                </div>
                <span class="step-text" :class="{ active: activeStep >= 1 }">{{ $t('Create DDT') }}</span>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
              <div class="d-flex align-items-center">
                <div class="step-indicator me-3" :class="{ active: activeStep >= 2 }">
                  <i class="bi bi-box-seam"></i>
                </div>
                <span class="step-text" :class="{ active: activeStep >= 2 }">{{ $t('Prepare Goods') }}</span>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
              <div class="d-flex align-items-center">
                <div class="step-indicator me-3" :class="{ active: activeStep >= 3 }">
                  <i class="bi bi-truck"></i>
                </div>
                <span class="step-text" :class="{ active: activeStep >= 3 }">{{ $t('Loading') }}</span>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
              <div class="d-flex align-items-center">
                <div class="step-indicator me-3" :class="{ active: activeStep >= 4 }">
                  <i class="bi bi-house-check"></i>
                </div>
                <span class="step-text" :class="{ active: activeStep >= 4 }">{{ $t('Delivery') }}</span>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
              <div class="d-flex align-items-center">
                <div class="step-indicator me-3" :class="{ active: activeStep >= 5 }">
                  <i class="bi bi-archive"></i>
                </div>
                <span class="step-text" :class="{ active: activeStep >= 5 }">{{ $t('Archive') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 1: Create Transport Document (DDT) -->
    <div v-if="activeStep === 1 && !pageLoader" class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="bi bi-file-earmark-text me-2"></i>
              {{ $t('Create Transport Document (DDT)') }}
            </h5>
          </div>
          <div class="card-body">
            <form @submit.prevent="submitDDT">
              <div class="row update-details p-3 mb-4 mx-0">
                <div class="col-md-6 mb-3">
                  <app-input type="advance-search-select" id="client" :label="$t('customer')" label-required
                    listValueField="full_name" v-model="ddt.client_id" :loading-length="10"
                    :fetch-url="SELECTED_CUSTOMER" :choose-label="$t('choose_a_customer')"
                    :errors="$errors(errors, 'client_id')" />
                </div>

                <div class="col-md-6 mb-3">
                  <app-input type="text" id="delivery_address" :label="$t('delivery_address')" label-required
                    v-model="ddt.delivery_address" :placeholder="$t('delivery_address')"
                    :errors="$errors(errors, 'delivery_address')" />
                </div>
                <div class="col-md-6 mb-3">
                  <app-input type="text" id="reason" :label="$t('reason')" label-required v-model="ddt.reason"
                    :placeholder="$t('reason_for_transport')" :errors="$errors(errors, 'reason')" />
                </div>
                <div class="col-md-6 mb-3">
                  <app-input type="select" id="warehouse" :label="$t('warehouse')" label-required :options="warehouses"
                    list-value-field="name" :choose-label="$t('choose_a_warehouse')" v-model="ddt.warehouse_id"
                    :errors="$errors(errors, 'warehouse_id')" />
                </div>
                <div class="col-md-6 mb-3">
                  <app-input type="number" id="departure_temperature" :label="$t('departure_temperature')"
                    v-model="ddt.departure_temperature" :placeholder="$t('departure_temperature')" step="0.1"
                    :errors="$errors(errors, 'departure_temperature')" />
                </div>
                <div class="col-md-6 mb-3">
                  <app-input type="textarea" id="notes" :label="$t('notes')" v-model="ddt.notes"
                    :placeholder="$t('additional_notes')" :errors="$errors(errors, 'notes')" />
                </div>
                <!-- DDT Number -->
                <div class="col-md-6 mb-3">
                  <app-input type="text" id="ddt_number" :label="$t('DDT Number')" label-required
                    v-model="ddt.ddt_number" :placeholder="$t('ddt number')" :errors="$errors(errors, 'ddt_number')" />
                </div>

                <!-- DDT Date -->
                <!-- <div class="col-md-6 mb-3">
                  <app-input type="date" id="ddt_date" :label="$t('DDT Date')" label-required v-model="ddt.ddt_date"
                    :errors="$errors(errors, 'ddt_date')" />
                </div> -->
                <div class="col-md-6 mb-3">
                  <app-input type="text" id="ddt_date" :label="$t('DDT Date')" label-required v-model="ddt.ddt_date"
                    placeholder="dd/mm/yyyy" :errors="$errors(errors, 'ddt_date')" />
                </div>

                <!-- Entry DDT Reference (multiple) -->
                <div class="col-md-6 mb-3">
                  <app-input type="textarea" id="entry_ddt_references" :label="$t('DDT Reference')"
                    v-model="ddt.entry_ddt_references" :placeholder="$t('DDT Reference')"
                    :errors="$errors(errors, 'entry_ddt_references')" />
                </div>

                <!-- Product Type -->
                <div class="col-md-6 mb-3">
                  <app-input type="select" id="product_type" :label="$t('Product Type')"
                    :options="[{ label: 'Perishable', value: 'perishable' }, { label: 'Non-Perishable', value: 'non_perishable' }]"
                    v-model="ddt.product_type" :choose-label="$t('choose_product_type')"
                    :errors="$errors(errors, 'product_type')" />
                </div>

                <!-- Pallet Number -->
                <div class="col-md-6 mb-3">
                  <app-input type="number" id="pallet_number" :label="$t('Pallet Number')" v-model="ddt.pallet_number"
                    :placeholder="$t('Pallet Number')" :errors="$errors(errors, 'pallet_number')" />
                </div>

                <!-- Format -->
                <div class="col-md-6 mb-3">
                  <app-input type="text" id="format" :label="$t('Format')" v-model="ddt.format"
                    :placeholder="$t('format')" :errors="$errors(errors, 'format')" />
                </div>

              </div>

              <!-- Products Section -->
              <div class="row">
                <div class="col-md-9 mb-3">
                  <app-input type="advance-search-select" id="products" :label="$t('product')" label-required
                    listValueField="pallet_id" v-model="selectedProductId" :loading-length="10" :fetch-url="SELECTED_PRODUCT"
                    :selected-disable="false" :choose-label="$t('choose_a_product')"
                    @searchSelect="changeProduct($event)" />
                </div>
                <div class="col-md-3 mb-3 d-flex justify-content-center flex-column">
                  <label class="invisible mb-2"> &nbsp; </label>
                  <button type="button" class="btn btn-primary" @click="addProduct">
                    {{ $t("add_product") }}
                  </button>
                </div>
              </div>

              <div class="col-12 mb-4 row align-items-center" v-if="products.length">
                <div class="labels col-12 row border-bottom p-3 product-table_head">
                  <div class="text-muted col-md-3">
                    {{ $t("products") }}
                  </div>
                  <div class="text-muted col-md-2">
                    {{ $t("quantity") }}
                  </div>
                  <div class="text-muted col-md-2">
                    {{ $t("batch_number") }}
                  </div>
                  <div class="text-muted col-md-2">
                    {{ $t("expiration_date") }}
                  </div>
                  <div class="text-muted col-md-2">
                    {{ $t("packaging_type") }}
                  </div>
                  <div class="text-muted col-md-1 text-right">
                    {{ $t("action") }}
                  </div>
                </div>
                <div v-for="(product, index) in products"
                  class="row align-items-baseline justify-content-between align-items-center col-md-12 border-bottom px-3"
                  :key="index">
                  <div class="col-md-3">
                    <div class="d-flex justify-content-between py-2 flex-wrap">
                      <div class="heading-title flex-1">
                        {{ $t('product_name') }}:
                      </div>
                      <div class="flex-1">{{ product.name }}</div>
                    </div>
                  </div>

                  <!-- Quantity in Kg -->
                  <div class="col-md-2">
                    <label class="form-label">{{ $t('quantity_kg') }} (Kg)</label>
                    <input type="number" class="form-control" v-model="product.quantity_kg" min="0" step="0.01"
                      placeholder="0.00" />
                  </div>

                  <!-- Quantity in Num Colli -->
                  <div class="col-md-2">
                    <label class="form-label">{{ $t('num_colli') }} (Num Colli)</label>
                    <input type="number" class="form-control" v-model="product.num_colli" min="0" step="1"
                      placeholder="0" />
                  </div>

                  <div class="col-md-2">
                    <div class="d-flex justify-content-between py-2 flex-wrap">
                      <div class="heading-title flex-1">
                        {{ $t('batch_number') }}:
                      </div>
                      <div class="flex-1">
                        <input v-model="product.batch_number" class="form-control" :placeholder="$t('batch_number')"
                          required />
                      </div>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="d-flex justify-content-between py-2 flex-wrap">
                      <div class="heading-title flex-1">
                        {{ $t('expiration_date') }}:
                      </div>
                      <div class="flex-1">
                        <input v-model="product.expiration_date" type="date" class="form-control" />
                      </div>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="d-flex justify-content-between py-2 flex-wrap">
                      <div class="heading-title flex-1">
                        {{ $t('packaging_type') }}:
                      </div>
                      <div class="flex-1">
                        <select v-model="product.packaging_type" class="form-control">
                          <option value="">{{ $t('choose_packaging') }}</option>
                          <option value="crates">{{ $t('crates') }}</option>
                          <option value="boxes">{{ $t('boxes') }}</option>
                          <option value="pallets">{{ $t('pallets') }}</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-1 text-right">
                    <button type="button" class="btn btn-danger btn-sm" @click="removeProduct(index)">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>

              <div class="row mt-4">
                <div class="col-12">
                  <button type="submit" class="btn btn-primary" :disabled="submitting">
                    <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                    {{ $t('create_ddt') }}
                  </button>
                </div>
              </div>
            </form>

            <div v-if="ddtCreated" class="alert alert-success mt-3">
              <i class="bi bi-check-circle me-2"></i>
              {{ $t('ddt_created_successfully') }} - ID: {{ ddtCreated.id }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-end">
            <button class="btn btn-outline-primary" @click="goToNextStep">
              <i class="bi bi-arrow-right me-2"></i>
              {{ $t('next') }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 2: Verify and Prepare Goods -->
    <div v-if="activeStep === 2 && !pageLoader" class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="bi bi-box-seam me-2"></i>
              {{ $t('Verify and Prepare Goods') }}
            </h5>
          </div>
          <div class="card-body">
            <div class="row update-details p-3 mb-4 mx-0">
              <div class="col-md-6 mb-3">
                <app-input type="number" id="prepare_ddt_id" :label="$t('ddt_id')" label-required
                  v-model="prepare.ddtId" :placeholder="$t('enter_ddt_id')" />
              </div>
              <div class="col-md-6 mb-3 d-flex align-items-end">
                <button class="btn btn-primary" @click="fetchProducts" :disabled="!prepare.ddtId">
                  <i class="bi bi-search me-2"></i>
                  {{ $t('fetch_products') }}
                </button>
              </div>
            </div>

            <div v-if="prepare.products.length" class="row">
              <div class="col-12">
                <h6 class="mb-3">{{ $t('products_to_prepare') }}</h6>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-light">
                      <tr>
                        <th>{{ $t('item_code') }}</th>
                        <th>{{ $t('description') }}</th>
                        <th>{{ $t('batch_number') }}</th>
                        <th>{{ $t('expiration_date') }}</th>
                        <th>{{ $t('preparation_notes') }}</th>
                        <th>{{ $t('prepared') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="product in prepare.products" :key="product.id">
                        <td><strong>{{ product.item_code }}</strong></td>
                        <td>{{ product.description }}</td>
                        <td>{{ product.batch_number }}</td>
                        <td>{{ product.expiration_date }}</td>
                        <td>
                          <input v-model="product.notes" class="form-control" :placeholder="$t('preparation_notes')" />
                        </td>
                        <td>
                          <div class="form-check">
                            <input type="checkbox" v-model="product.prepared" class="form-check-input" />
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <button class="btn btn-success" @click="submitPreparation">
                  <i class="bi bi-check-circle me-2"></i>
                  {{ $t('mark_as_prepared') }}
                </button>
              </div>
            </div>

            <div v-if="prepare.success" class="alert alert-success mt-3">
              <i class="bi bi-check-circle me-2"></i>
              {{ $t('goods_prepared_successfully') }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <button class="btn btn-outline-primary" @click="goToPreviousStep">
              <i class="bi bi-arrow-left me-2"></i>
              {{ $t('previous') }}
            </button>
            <button class="btn btn-outline-primary" @click="goToNextStep">
              <i class="bi bi-arrow-right me-2"></i>
              {{ $t('next') }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 3: Loading and Transport -->
    <div v-if="activeStep === 3 && !pageLoader" class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="bi bi-truck me-2"></i>
              {{ $t('Loading and Transport') }}
            </h5>
          </div>
          <div class="card-body">
            <div class="row update-details p-3 mb-4 mx-0">
              <div class="col-md-6 mb-3">
                <app-input type="number" id="loading_ddt_id" :label="$t('ddt_id')" label-required
                  v-model="loading.ddtId" :placeholder="$t('enter_ddt_id')" />
              </div>
              <div class="col-md-6 mb-3 d-flex align-items-end">
                <button class="btn btn-primary" @click="fetchLoadingDDT" :disabled="!loading.ddtId">
                  <i class="bi bi-search me-2"></i>
                  {{ $t('fetch_ddt') }}
                </button>
              </div>
            </div>

            <div v-if="loading.ddt" class="row">
              <div class="col-12">
                <div class="alert alert-info">
                  <strong>{{ $t('ddt_id') }}: {{ loading.ddt.id }}</strong>
                </div>
                <form @submit.prevent="submitLoading">
                  <div class="row update-details p-3 mb-4 mx-0">
                    <div class="col-md-6 mb-3">
                      <app-input type="number" id="departure_temperature" :label="$t('departure_temperature')"
                        v-model="loading.departure_temperature" :placeholder="$t('departure_temperature')" step="0.1" />
                    </div>
                    <div class="col-md-6 mb-3">
                      <app-input type="textarea" id="comments" :label="$t('comments')" v-model="loading.comments"
                        :placeholder="$t('loading_comments')" />
                    </div>
                    <div class="col-md-12 mb-3">
                      <label class="form-label">{{ $t('driver_signature') }}</label>
                      <input type="file" @change="onDriverSignatureChange" accept="image/*" class="form-control"
                        required />
                    </div>
                  </div>
                  <button type="submit" class="btn btn-success">
                    <i class="bi bi-truck me-2"></i>
                    {{ $t('mark_as_loaded_departed') }}
                  </button>
                </form>
              </div>
            </div>

            <div v-if="loading.success" class="alert alert-success mt-3">
              <i class="bi bi-check-circle me-2"></i>
              {{ $t('loading_departure_recorded') }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <button class="btn btn-outline-primary" @click="goToPreviousStep">
              <i class="bi bi-arrow-left me-2"></i>
              {{ $t('previous') }}
            </button>
            <button class="btn btn-outline-primary" @click="goToNextStep">
              <i class="bi bi-arrow-right me-2"></i>
              {{ $t('next') }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 4: Delivery to Recipient -->
    <div v-if="activeStep === 4 && !pageLoader" class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="bi bi-house-check me-2"></i>
              {{ $t('Delivery to Recipient') }}
            </h5>
          </div>
          <div class="card-body">
            <div class="row update-details p-3 mb-4 mx-0">
              <div class="col-md-6 mb-3">
                <app-input type="number" id="delivery_ddt_id" :label="$t('ddt_id')" label-required
                  v-model="delivery.ddtId" :placeholder="$t('enter_ddt_id')" />
              </div>
              <div class="col-md-6 mb-3 d-flex align-items-end">
                <button class="btn btn-primary" @click="fetchDeliveryProducts" :disabled="!delivery.ddtId">
                  <i class="bi bi-search me-2"></i>
                  {{ $t('fetch_products') }}
                </button>
              </div>
            </div>

            <div v-if="delivery.products.length" class="row">
              <div class="col-12">
                <h6 class="mb-3">{{ $t('products_to_deliver') }}</h6>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-light">
                      <tr>
                        <th>{{ $t('item_code') }}</th>
                        <th>{{ $t('description') }}</th>
                        <th>{{ $t('batch_number') }}</th>
                        <th>{{ $t('delivery_notes') }}</th>
                        <th>{{ $t('delivered') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="product in delivery.products" :key="product.id">
                        <td><strong>{{ product.item_code }}</strong></td>
                        <td>{{ product.description }}</td>
                        <td>{{ product.batch_number }}</td>
                        <td>
                          <input v-model="product.notes" class="form-control" :placeholder="$t('delivery_notes')" />
                        </td>
                        <td>
                          <div class="form-check">
                            <input type="checkbox" v-model="product.delivered" class="form-check-input" />
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="row update-details p-3 mb-4 mx-0">
                  <div class="col-md-6 mb-3">
                    <app-input type="textarea" id="delivery_issues" :label="$t('delivery_issues')"
                      v-model="delivery.issues" :placeholder="$t('issues_or_comments')" />
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">{{ $t('recipient_signature') }}</label>
                    <input type="file" @change="onRecipientSignatureChange" accept="image/*" class="form-control"
                      required />
                  </div>
                </div>
                <button class="btn btn-success" @click="submitDelivery">
                  <i class="bi bi-check-circle me-2"></i>
                  {{ $t('mark_as_delivered') }}
                </button>
              </div>
            </div>

            <div v-if="delivery.success" class="alert alert-success mt-3">
              <i class="bi bi-check-circle me-2"></i>
              {{ $t('delivery_recorded_successfully') }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <button class="btn btn-outline-primary" @click="goToPreviousStep">
              <i class="bi bi-arrow-left me-2"></i>
              {{ $t('previous') }}
            </button>
            <button class="btn btn-outline-primary" @click="goToNextStep">
              <i class="bi bi-arrow-right me-2"></i>
              {{ $t('next') }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Step 5: Archiving and History -->
    <div v-if="activeStep === 5 && !pageLoader" class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">
              <i class="bi bi-archive me-2"></i>
              {{ $t('Archiving and History') }}
            </h5>
          </div>
          <div class="card-body">
            <div class="row update-details p-3 mb-4 mx-0">
              <div class="col-md-3 mb-3">
                <app-input type="number" id="filter_client_id" :label="$t('customer')"
                  v-model="history.filters.client_id" :placeholder="$t('customer_id')" />
              </div>
             
              <div class="col-md-3 mb-3">
                <app-input type="text" id="filter_ddt_date" :label="$t('DDT Date')" v-model="history.filters.ddt_date"
                  placeholder="dd/mm/yyyy" />
              </div>

              <div class="col-md-3 mb-3">
                <app-input type="text" id="filter_batch" :label="$t('batch_number')"
                  v-model="history.filters.batch_number" :placeholder="$t('batch_number')" />
              </div>
             
              <div class="col-md-3 mb-3">
                <app-input type="number" id="filter_document" :label="$t('document_number')"
                  v-model="history.filters.document_number" :placeholder="$t('document_number')" />
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-12">
                <button class="btn btn-primary" @click="fetchHistory">
                  <i class="bi bi-search me-2"></i>
                  {{ $t('search') }}
                </button>
              </div>
            </div>

            <div v-if="history.results.length" class="row">
              <div class="col-12">
                <h6 class="mb-3">{{ $t('ddt_history') }}</h6>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-light">
                      <tr>
                        <th>{{ $t('id') }}</th>
                        <th>{{ $t('customer') }}</th>
                        <th>{{ $t('date') }}</th>
                        <th>{{ $t('batch') }}</th>
                        <th>{{ $t('status') }}</th>
                        <th>{{ $t('pdf') }}</th>
                        <th>{{ $t('action') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(doc, index) in history.results" :key="doc.id">
                        <td>{{ index + 1 }}</td>
                        <td>{{ doc.client_id }}</td>

                        <td>{{ doc.ddt_date }}</td>

                        <td>{{ doc.ddt_number }}</td>
                        <td>
                          <span class="badge" :class="getStatusBadgeClass(doc.status)">
                            {{ doc.status }}
                          </span>
                        </td>

                        <td>
                          <a v-if="doc.pdf_path" :href="pdfUrl(doc.pdf_path)" target="_blank"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i>
                            {{ $t('download_pdf') }}
                          </a>
                        </td>
                        <td>
                          <button class="btn btn-sm btn-warning" @click="archiveDDT(doc.id)">
                            <i class="bi bi-archive me-1"></i>
                            {{ $t('archive') }}
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div v-if="history.success" class="alert alert-success mt-3">
              <i class="bi bi-check-circle me-2"></i>
              {{ $t('ddt_archived_successfully') }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-start">
            <button class="btn btn-outline-primary" @click="goToPreviousStep">
              <i class="bi bi-arrow-left me-2"></i>
              {{ $t('previous') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { SELECTED_CUSTOMER, SELECTED_PRODUCT } from "@services/endpoints/invoice";
// import { formatDateToLocal } from "@utilities/helpers";

export default {
  name: 'DDTWorkflow',
  data() {
    return {
      activeStep: 1,
      submitting: false,
      pageLoader: false,
      errors: {},
      SELECTED_CUSTOMER,
      SELECTED_PRODUCT,
      warehouses: [
        { id: 1, name: 'Main Warehouse' },
        { id: 2, name: 'Secondary Warehouse' },
        { id: 3, name: 'Distribution Center' },
      ],
      selectedProductId: null,
      selectedProduct: null,
      ddt: {
        client_id: '',
        delivery_address: '',
        reason: '',
        warehouse_id: '',
        notes: '',
        departure_temperature: '',
      },
      products: [],
      ddtCreated: null,
      prepare: {
        ddtId: '',
        products: [],
        success: false,
      },
      loading: {
        ddtId: '',
        ddt: null,
        departure_temperature: '',
        comments: '',
        driver_signature: null,
        success: false,
      },
      delivery: {
        ddtId: '',
        products: [],
        issues: '',
        recipient_signature: null,
        success: false,
      },
      history: {
        filters: {
          client_id: '',
          date: '',
          batch_number: '',
          document_number: '',
        },
        results: [],
        success: false,
      },
    };
  },
  methods: {
    changeProduct(product) {
      this.selectedProduct = product;
    },
    addProduct() {
      if (!this.selectedProduct) {
        alert('Please select a product first');
        return;
      }

      const newProduct = {
        product_id: this.selectedProduct.id,
        name: this.selectedProduct.name,
        item_code: this.selectedProduct.code || '',
        description: this.selectedProduct.description || this.selectedProduct.name,
        quantity: 1,
        batch_number: '',
        expiration_date: '',
        weight: this.selectedProduct.weight || '',
        num_packages: 1,
        packaging_type: '',
        departure_temperature: '',
        notes: '',
      };

      this.products.push(newProduct);
      this.selectedProductId = null;
      this.selectedProduct = null;
    },
    removeProduct(index) {
      this.products.splice(index, 1);
    },
    quantityIncrement(product, quantity) {
      product.quantity = parseFloat(quantity) + 1;
    },
    quantityDecrement(product, quantity) {
      if (parseFloat(quantity) > 1) {
        product.quantity = parseFloat(quantity) - 1;
      }
    },
    async submitDDT() {
      this.submitting = true;
      this.ddtCreated = null;

      try {
        // Prepare full payload including DDT + products
        const payload = {
          ...this.ddt,

          ddt_number: this.ddt.ddt_number || '',
          ddt_date: this.ddt.ddt_date || '',
          entry_ddt_references: this.ddt.entry_ddt_references || '',
          product_type: this.ddt.product_type || '',
          pallet_number: this.ddt.pallet_number || '',
          format: this.ddt.format || '',
          products: this.products.map(product => ({
            product_id: product.product_id,
            item_code: product.item_code || '',
            description: product.description || '',
            quantity_kg: product.quantity_kg || 0,
            num_colli: product.num_colli || 0,
            batch_number: product.batch_number || '',
            expiration_date: product.expiration_date || '',
            weight: product.weight || null,
            num_packages: product.num_packages || null,
            packaging_type: product.packaging_type || '',
            departure_temperature: product.departure_temperature || null,
            notes: product.notes || '',
          }))
        };

        // Send to Laravel
        const { data: ddt } = await axios.post('/api/transport-documents', payload);

        // Reset form after success
        this.ddtCreated = ddt;
        this.ddt = {
          client_id: '',
          delivery_address: '',
          reason: '',
          warehouse_id: '',
          notes: '',
          departure_temperature: '',
          ddt_number: '',
          ddt_date: '',
          entry_ddt_references: '',
          product_type: '',
          pallet_number: '',
          format: '',
        };
        this.products = [];

      } catch (e) {
        const message = e.response?.data?.message || e.message;
        alert('Error creating DDT: ' + message);
      } finally {
        this.submitting = false;
      }
    },

    async fetchProducts() {
      this.prepare.success = false;
      try {
        // Fetch the DDT details
        const { data: ddt } = await axios.get(`/api/transport-documents/${this.prepare.ddtId}`);
        // Fetch the products associated with the DDT
        const { data: products } = await axios.get(`/api/transport-document-products?transport_document_id=${this.prepare.ddtId}`);

        // Map the products to the format expected by the prepare.products array
        this.prepare.products = products.map(product => ({
          id: product.product_id,
          item_code: product.item_code || '',
          description: product.description || '',
          batch_number: product.batch_number || '',
          expiration_date: product.expiration_date || '',
          quantity: product.quantity || 1,
          prepared: product.is_prepared || false,
          notes: product.preparation_notes || ''
        }));
      } catch (e) {
        alert('Error fetching products: ' + (e.response?.data?.message || e.message));
      }
    },
    async submitPreparation() {
      try {
        const prepared_products = this.prepare.products
          .filter(p => p.prepared)
          .map(p => ({
            product_id: p.id,
            notes: p.notes?.trim() || null
          }));

        if (!prepared_products.length) {
          alert(this.$t('no_products_marked_prepared'));
          return;
        }

        await axios.post(
          `/api/transport-documents/${this.prepare.ddtId}/prepare`,
          { prepared_products }
        );

        this.prepare.success = true;
        // Optionally, update local state to show which were prepared
        this.prepare.products = this.prepare.products.map(p => ({
          ...p,
          prepared: false,
          notes: '',
        }));



      } catch (e) {
        alert(this.$t('error_submitting_preparation') + ': ' + (e.response?.data?.message || e.message));
      }
    },

    async fetchLoadingDDT() {
      this.loading.success = false;
      try {
        const { data } = await axios.get(`/api/transport-documents/${this.loading.ddtId}`);
        this.loading.ddt = data;
      } catch (e) {
        alert('Error fetching DDT: ' + (e.response?.data?.message || e.message));
      }
    },
    onDriverSignatureChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.loading.driverSignatureFile = file;
      }
    },

    async fetchLoadingDDT() {
      this.loading.success = false;
      try {
        const { data } = await axios.get(`/api/transport-documents/${this.loading.ddtId}`);
        this.loading.ddt = data;
      } catch (e) {
        alert('Error fetching DDT: ' + (e.response?.data?.message || e.message));
      }
    },
    onDriverSignatureChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.loading.driverSignatureFile = file;
      }
    },

    async submitLoading() {
      try {
        const formData = new FormData();
        formData.append('departure_temperature', this.loading.departure_temperature);
        formData.append('comments', this.loading.comments);

        // ✅ Use correct field name expected by backend
        if (this.loading.driverSignatureFile) {
          formData.append('driver_signature', this.loading.driverSignatureFile);
        }

        await axios.post(`/api/transport-documents/${this.loading.ddtId}/load`, formData, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
          withCredentials: true, // ✅ Required if you're using Laravel Sanctum
        });

        this.loading.success = true;
      } catch (e) {
        alert('Error submitting loading data: ' + (e.response?.data?.message || e.message));
      }
    },




    async fetchDeliveryProducts() {
      try {
        const { data } = await axios.get(`/api/transport-documents/${this.delivery.ddtId}/products`);
        this.delivery.products = data.products.map(p => ({
          ...p,
          delivered: false,
          notes: ''
        }));
      } catch (e) {
        alert('Error fetching delivery products: ' + (e.response?.data?.message || e.message));
      }
    },
    onRecipientSignatureChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.delivery.recipientSignatureFile = file;
      }
    },



    async submitDelivery() {
      try {
        const formData = new FormData();
        formData.append('issues', this.delivery.issues);

        // Append each delivered product using indexed keys
        this.delivery.products.forEach((product, index) => {
          if (product.delivered) {
            formData.append(`delivered_products[${index}][product_id]`, product.id);
            formData.append(`delivered_products[${index}][notes]`, product.notes || '');
          }
        });

        // Add recipient signature
        if (this.delivery.recipientSignatureFile) {
          formData.append('recipient_signature', this.delivery.recipientSignatureFile);
        }

        const response = await axios.post(`/api/transport-documents/${this.delivery.ddtId}/deliver`, formData, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        });

        this.delivery.success = true;

        // Handle PDF path from response
        if (response.data.pdf_path) {
          this.ddtCreated = { ...this.ddtCreated, pdf_path: response.data.pdf_path };
          alert(this.$t('delivery_recorded_successfully') + ' PDF generated: ' + response.data.pdf_path);
        }
      } catch (e) {
        alert('Error submitting delivery: ' + (e.response?.data?.message || e.message));
      }
    },
    async fetchHistory() {
      this.history.success = false;
      try {
        const params = {};
        if (this.history.filters.client_id) params.client_id = this.history.filters.client_id;
        // if (this.history.filters.date) params.date = this.history.filters.date;
        if (this.history.filters.ddt_date) {
          params.ddt_date = this.history.filters.ddt_date;
        }
        if (this.history.filters.batch_number) params.batch_number = this.history.filters.batch_number;
        if (this.history.filters.document_number) params.id = this.history.filters.document_number;
        const { data } = await axios.get('/api/transport-documents', { params });
        for (const doc of data) {
          const res = await axios.get(`/api/transport-documents/${doc.id}/products`);
          doc.products = res.data;
        }
        this.history.results = data;
      } catch (e) {
        alert('Error fetching DDT history: ' + (e.response?.data?.message || e.message));
      }
    },
    pdfUrl(path) {
      return `/storage/${path}`;
    },
    async archiveDDT(id) {
      try {
        await axios.post(`/api/transport-documents/${id}/archive`);
        this.history.success = true;
        this.fetchHistory();
      } catch (e) {
        alert('Error archiving DDT: ' + (e.response?.data?.message || e.message));
      }
    },
    getStatusBadgeClass(status) {
      const statusClasses = {
        'draft': 'bg-secondary',
        'prepared': 'bg-info',
        'in_transit': 'bg-warning',
        'delivered': 'bg-success',
        'archived': 'bg-dark',
      };
      return statusClasses[status] || 'bg-secondary';
    },
    goToPreviousStep() {
      if (this.activeStep > 1) {
        this.activeStep -= 1;
      }
    },
    // goToNextStep() {
    //   if (this.activeStep < 5) {
    //     this.activeStep += 1;
    //   }
    // },
    goToNextStep() {
      if (this.activeStep === 1 && this.ddtCreated) {
        this.prepare.ddtId = this.ddtCreated.id;
      }

      if (this.activeStep === 2 && this.prepare.ddtId && this.prepare.success) {
        this.loading.ddtId = this.prepare.ddtId;
        this.fetchLoadingDDT();
      }

      if (this.activeStep === 3 && this.loading.ddtId && this.loading.success) {
        this.delivery.ddtId = this.loading.ddtId;
        this.fetchDeliveryProducts();
      }

      if (this.activeStep === 4 && this.ddtCreated && this.delivery.success) {
        this.history.filters.client_id = this.ddtCreated.client_id;
        this.fetchHistory();
      }

      if (this.activeStep < 5) {
        this.activeStep += 1;
      }
    }

  },
};
</script>

<style scoped>
.step-indicator {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #6c757d;
  transition: all 0.3s ease;
}

.step-indicator.active {
  background-color: #0d6efd;
  color: white;
}

.step-text {
  color: #6c757d;
  font-weight: 500;
  transition: all 0.3s ease;
}

.step-text.active {
  color: #0d6efd;
  font-weight: 600;
}

.card {
  border: 1px solid #dee2e6;
  border-radius: 0.375rem;
  box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
  padding: 1rem;
}

.card-footer {
  background-color: #f8f9fa;
  border-top: 1px solid #dee2e6;
  padding: 1rem;
}

.card-title {
  color: #495057;
  font-weight: 600;
}

.table th {
  background-color: #f8f9fa;
  border-color: #dee2e6;
  font-weight: 600;
  color: #495057;
}

.badge {
  font-size: 0.75rem;
  font-weight: 500;
}

.btn {
  border-radius: 0.375rem;
  font-weight: 500;
}

.alert {
  border-radius: 0.375rem;
  border: none;
}

.form-control {
  border-radius: 0.375rem;
  border: 1px solid #ced4da;
}

.form-control:focus {
  border-color: #86b7fe;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.product-table_head {
  background-color: #f8f9fa;
}

.heading-title {
  font-weight: 600;
  color: #495057;
}

.text-brand {
  color: #0d6efd;
}

.cursor-pointer {
  cursor: pointer;
}
</style>