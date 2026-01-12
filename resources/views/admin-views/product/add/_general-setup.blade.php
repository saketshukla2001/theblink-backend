<div class="general_wrapper mt-3">
    <div class="outline-wrapper">
        <div class="card rest-part bg-animate">
            <div class="card-header d-flex justify-content-between align-items-center pc-header-ai-btn ">
                <div class="d-flex align-items-center gap-2">
                    <i class="fi fi-sr-user"></i>
                    <h3 class="mb-0">{{ translate('general_setup') }}</h3>
                </div>
                <button type="button"
                    class="btn bg-white text-primary bg-transparent shadow-none border-0 opacity-1 generate_btn_wrapper p-0 general_setup_auto_fill"
                    id="general_setup_auto_fill"
                        data-route="{{ route('admin.product.general-setup-auto-fill') }}"  data-lang="en">
                    <div class="btn-svg-wrapper">
                        <img width="18" height="18" class=""
                            src="{{ dynamicAsset(path: 'public/assets//back-end/img/ai/blink-right-small.svg') }}" alt="">
                    </div>
                    <span class="ai-text-animation d-none" role="status">
                        {{ translate('Just_a_second') }}
                    </span>
                    <span class="btn-text">{{ translate('Generate') }}</span>
                </button>
            </div>
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="form-label">
                                {{ translate('product_Type') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="product_type" id="product_type" class="form-select"  data-required-msg="{{ translate('product_type_field_is_required') }}" required>
                                    <option value="physical" selected>{{ translate('physical') }}</option>
                                    @if($digitalProductSetting)
                                        <option value="digital">{{ translate('digital') }}</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="name" class="form-label">
                                {{ translate('category') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <select class="custom-select action-get-request-onchange" name="category_id" id="category_id"
                                    data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-category-select"
                                    data-element-type="select"
                                    data-placeholder="{{ translate('select_category') }}"
                                    data-required-msg="{{ translate('category_name_is_required') }}"
                                    required>
                                <option value="{{ old('category_id') }}" selected disabled>
                                    {{ translate('select_category') }}
                                </option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}"
                                        {{ old('name') == $category['id'] ? 'selected' : '' }}>
                                        {{ $category['defaultName'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="name" class="form-label">{{ translate('sub_Category') }}</label>
                            <select class="custom-select action-get-request-onchange" name="sub_category_id"
                                    id="sub-category-select"
                                    data-url-prefix="{{ url('/admin/products/get-categories?parent_id=') }}"
                                    data-element-id="sub-sub-category-select"
                                    data-element-type="select"
                                    data-placeholder="{{ translate('select_Sub_Category') }}"
                            >
                                <option value="{{ null }}" selected disabled>
                                    {{ translate('select_Sub_Category') }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label for="name" class="form-label">{{ translate('sub_Sub_Category') }}</label>
                            <select class="custom-select" name="sub_sub_category_id"
                                    id="sub-sub-category-select"
                                    data-placeholder="{{ translate('select_Sub_Sub_Category') }}"
                            >
                                <option value="{{ null }}" selected disabled>
                                    {{ translate('select_Sub_Sub_Category') }}
                                </option>
                            </select>
                        </div>
                    </div>
                    @if($brandSetting)
                        <div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
                            <div class="form-group">
                                <label class="form-label">
                                    {{ translate('brand') }}
                                </label>
                                <select class="custom-select" name="brand_id" id="brand_id">
                                    <option value="{{ null }}" selected disabled>
                                        {{ translate('select_Brand') }}
                                    </option>
                                    <option value="{{ null }}">
                                        {{ translate('No_Brand') }}
                                    </option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand['id'] }}">{{ $brand['defaultName'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif


                    <div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
    <div class="form-group">
        <label class="form-label">
            {{ translate('Car_Make') }}
            <span class="input-required-icon">*</span>
        </label>

        <select name="car_maker_id"
                id="car_maker_id"
                class="form-select action-get-request-onchange"
                data-url-prefix="{{ url('/admin/car-maker/get-models?car_maker_id=') }}"
                data-element-id="car_model_id"
                data-element-type="select"
                data-reset-elements="model_year_id"
                required>
            <option value="" selected disabled>
                {{ translate('Select_Car_Make') }}
            </option>

            @foreach($carMakers as $maker)
                <option value="{{ $maker->id }}">
                    {{ $maker->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>




<div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
    <div class="form-group">
        <label class="form-label">
            {{ translate('Car_Model') }}
            <span class="input-required-icon">*</span>
        </label>

        <!-- ❌ action-get-request-onchange HATA DIYA -->
        <select name="car_model_id"
                id="car_model_id"
                class="form-select"
                required>
            <option value="" selected disabled>
                {{ translate('Select_Car_Model') }}
            </option>

            @foreach($carModels as $model)
                <option value="{{ $model->id }}">
                    {{ $model->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>



<div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
    <div class="form-group">
        <label class="form-label">
            {{ translate('Model_Year') }}
            <span class="input-required-icon">*</span>
        </label>

        <select name="model_year_id"
                id="model_year_id"
                class="form-select"
                required>
            <option value="" selected disabled>
                {{ translate('Select_Model_Year') }}
            </option>
        </select>
    </div>
</div>




<div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
    <div class="form-group">
        <label class="form-label">
            {{ translate('Modification') }}
            <span class="input-required-icon">*</span>
        </label>

        <select name="modification_id"
        id="modification_id"
        class="form-select"
        required>
    <option value="" selected disabled>
        {{ translate('Select_Modification') }}
    </option>
</select>
    </div>
</div>


                    <div class="col-md-6 col-lg-4 col-xl-3 show-for-digital-product">
                        <div class="form-group">
                            <label class="form-label">
                                {{ translate("Author") }}/{{ translate("Creator") }}/{{ translate("Artist") }}
                            </label>
                            <select class="custom-select tags" name="authors[]" multiple="multiple" id="mySelect">
                                @foreach($digitalProductAuthors as $authors)
                                    <option value="{{ $authors['name'] }}">{{ $authors['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3 show-for-digital-product">
                        <div class="form-group">
                            <label class="form-label">{{ translate("Publishing_House") }}</label>
                            <select class="custom-select tags" name="publishing_house[]" multiple="multiple" >
                                @foreach($publishingHouseList as $publishingHouse)
                                    <option value="{{ $publishingHouse['name'] }}">
                                        {{ $publishingHouse['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3 show-for-digital-product">
                        <div class="form-group">
                            <label for="digital-product-type-input" class="form-label">
                                {{ translate("delivery_type") }}
                                <span class="input-required-icon">*</span>
                                <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                                      aria-label="{{
                                            translate('for_Ready_Product_deliveries,_customers_can_pay_&_instantly_download_pre-uploaded_digital_products').' '.
                                            translate('For_Ready_After_Sale_deliveries,_customers_pay_first_then_admin_uploads_the_digital_products_that_become_available_to_customers_for_download') }}"
                                      data-bs-title="{{
                                            translate('for_Ready_Product_deliveries,_customers_can_pay_&_instantly_download_pre-uploaded_digital_products').' '.
                                            translate('For_Ready_After_Sale_deliveries,_customers_pay_first_then_admin_uploads_the_digital_products_that_become_available_to_customers_for_download') }}">
                                            <i class="fi fi-sr-info"></i>
                                        </span>
                            </label>
                            <div class="select-wrapper">
                                <select name="digital_product_type" id="digital-product-type-input" class="form-select"
                                        required>
                                    <option value="ready_after_sell">{{ translate("ready_After_Sell") }}</option>
                                    <option value="ready_product">{{ translate("ready_Product") }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="form-group">
                            <label class="form-label d-flex justify-content-between gap-2">
                            <span class="d-flex align-items-center gap-2">
                                {{ translate('product_SKU') }}
                                <span class="input-required-icon">*</span>
                                <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                                      aria-label="{{ translate('create_a_unique_product_code_by_clicking_on_the_Generate_Code_button') }}"
                                      data-bs-title="{{ translate('create_a_unique_product_code_by_clicking_on_the_Generate_Code_button') }}">
                                    <i class="fi fi-sr-info"></i>
                                </span>
                            </span>
                                <span
                                    class="style-one-pro cursor-pointer user-select-none text-primary action-onclick-generate-number"
                                    data-input="#generate-sku-code">
                                {{ translate('generate_code') }}
                            </span>
                            </label>
                            <input type="text" minlength="6" id="generate-sku-code" name="code"
                                   class="form-control" value="{{ old('code') }}"
                                   placeholder="{{ translate('ex').': 161183'}}"  data-required-msg="{{ translate('sku_field_is_required') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3 show-for-physical-product">
                        <div class="form-group">
                            <label class="form-label">
                                {{ translate('unit') }}
                                <span class="input-required-icon">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select class="form-select" name="unit" id="unit">
                                    @foreach (units() as $unit)
                                        <option value="{{ $unit }}" {{ old('unit') == $unit ? 'selected' : '' }}>
                                            {{ $unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group">
                            <label class="form-label d-flex align-items-center gap-2">
                                {{ translate('search_tags') }}
                                <span class="tooltip-icon cursor-pointer" data-bs-toggle="tooltip"
                                      aria-label="{{ translate('add_the_product_search_tag_for_this_product_that_customers_can_use_to_search_quickly') }}"
                                      data-bs-title="{{ translate('add_the_product_search_tag_for_this_product_that_customers_can_use_to_search_quickly') }}">
                                  <i class="fi fi-sr-info"></i>
                            </span>
                            </label>
                            <input type="text" class="form-control" placeholder="{{ translate('enter_tag') }}"
                                   name="tags" id="tags" data-role="tagsinput">
                        </div>
                    </div>

                    <input type="hidden"  id="generated_combinations" name="generated_combinations" value="">
                </div>
            </div>
        </div>
    </div>
</div>



@push('script')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const modelSelect        = document.getElementById('car_model_id');
    const yearSelect         = document.getElementById('model_year_id');
    const modificationSelect = document.getElementById('modification_id');

    const GET_YEARS_URL =
        "{{ route('admin.car-model.get-years') }}";

    const GET_MODIFICATIONS_URL =
        "{{ route('admin.model-year.get-modifications') }}";

    // ===============================
    // LOAD MODEL YEARS (Car Model → Year)
    // ===============================
    function loadYears(modelId, selectedYear = null) {

        yearSelect.innerHTML =
            '<option value="">Loading...</option>';

        // reset modification
        modificationSelect.innerHTML =
            '<option value="" selected disabled>Select Modification</option>';

        fetch(GET_YEARS_URL + '?car_model_id=' + modelId)
            .then(res => res.json())
            .then(data => {

                console.log('MODEL YEARS ✅', data);

                yearSelect.innerHTML =
                    '<option value="" selected disabled>Select Model Year</option>';

                if (!Array.isArray(data) || data.length === 0) {
                    yearSelect.innerHTML +=
                        '<option value="">No years found</option>';
                    return;
                }

                data.forEach(item => {
                    const selected =
                        selectedYear && selectedYear == item.id ? 'selected' : '';

                    yearSelect.innerHTML +=
                        `<option value="${item.id}" ${selected}>${item.year}</option>`;
                });

                // 🔥 edit case me year select hone ke baad mods load
                if (selectedYear) {
                    loadModifications(selectedYear);
                }
            })
            .catch(error => {
                console.error('YEAR FETCH ERROR ❌', error);
                yearSelect.innerHTML =
                    '<option value="">Error loading years</option>';
            });
    }

    // ===============================
    // LOAD MODIFICATIONS (Year → Modification)
    // ===============================
    function loadModifications(yearId, selectedModification = null) {

        modificationSelect.innerHTML =
            '<option value="">Loading...</option>';

        fetch(GET_MODIFICATIONS_URL + '?model_year_id=' + yearId)
            .then(res => res.json())
            .then(data => {

                console.log('MODIFICATIONS ✅', data);

                modificationSelect.innerHTML =
                    '<option value="" selected disabled>Select Modification</option>';

                if (!Array.isArray(data) || data.length === 0) {
                    modificationSelect.innerHTML +=
                        '<option value="">No modification found</option>';
                    return;
                }

                data.forEach(item => {
                    const selected =
                        selectedModification && selectedModification == item.id
                            ? 'selected'
                            : '';

                    modificationSelect.innerHTML +=
                        `<option value="${item.id}" ${selected}>${item.name}</option>`;
                });
            })
            .catch(error => {
                console.error('MODIFICATION FETCH ERROR ❌', error);
                modificationSelect.innerHTML =
                    '<option value="">Error loading modification</option>';
            });
    }

    // ===============================
    // EVENTS
    // ===============================
    modelSelect.addEventListener('change', function () {
        if (this.value) {
            loadYears(this.value);
        }
    });

    yearSelect.addEventListener('change', function () {
        if (this.value) {
            loadModifications(this.value);
        }
    });

    // ===============================
    // EDIT PRODUCT CASE
    // ===============================
    @if(isset($product))
        loadYears(
            "{{ $product->car_model_id }}",
            "{{ $product->model_year_id }}"
        );

        loadModifications(
            "{{ $product->model_year_id }}",
            "{{ $product->modification_id }}"
        );
    @endif

});
</script>
@endpush






