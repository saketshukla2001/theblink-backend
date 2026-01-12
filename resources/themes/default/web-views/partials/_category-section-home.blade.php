@if ($categories->count() > 0 )

<section class="container py-0 rtl px-0 px-md-3">
    <div class="__inline-62">
        <div>
            <div class="card __shadow h-100 max-md-shadow-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-baseline mb-3">
                        <h2 class="categories-title m-0 letter-spacing-0">
                            <span class="font-semibold">Search by Vehicle</span>
                        </h2>
                    </div>

                    <form action="{{ route('products') }}" method="GET">
                        <div class="row mt-3">

                            <!-- MAKER -->
                            <div class="col-md-3 col-12 mb-2">
                                <select class="form-control" id="maker" name="maker_id">
                                    <option value="">Select Car Maker</option>
                                    @foreach($makers as $maker)
                                        <option value="{{ $maker->id }}">{{ $maker->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- MODEL -->
                            <div class="col-md-3 col-12 mb-2">
                                <select class="form-control" id="model" name="model_id" disabled>
                                    <option value="">Select Model</option>
                                </select>
                            </div>

                            <!-- YEAR -->
                            <div class="col-md-2 col-12 mb-2">
                                <select class="form-control" id="year" name="year_id" disabled>
                                    <option value="">Select Year</option>
                                </select>
                            </div>

                            <!-- MODIFICATION -->
                            <div class="col-md-2 col-12 mb-2">
                            <select class="form-control" id="modification" name="modification_id">
    <option value="">Select Modification</option>
</select>
                            </div>

                            <!-- BUTTON -->
                            <div class="col-md-2 col-12 mb-2">
                                <button class="btn btn--primary w-100">
                                    Search Parts
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>


    <section class="container py-0 rtl px-0 px-md-3">
        <div class="__inline-62">
            <div>
                <div class="card __shadow h-100 max-md-shadow-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h2 class="categories-title m-0 letter-spacing-0">
                                <span class="font-semibold">{{ translate('categories')}}</span>
                            </h2>
                            <div>
                                <a class="text-capitalize view-all-text web-text-primary"
                                   href="{{route('categories')}}">{{ translate('view_all')}}
                                    <i class="czi-arrow-{{Session::get('direction') === "rtl" ? 'left mr-1 ml-n1 mt-1 float-left' : 'right ml-1 mr-n1'}}"></i>
                                </a>
                            </div>
                        </div>
                        <div class="d-none d-lg-block">
                            <div class="row mt-3">
                                @foreach($categories as $key => $category)
                                    @if ($key < 8)
                                        <div class="text-center __m-5px __cate-item">
                                            <a href="{{ route('category-products', ['slug' => $category['slug']]) }}" class="d-flex flex-column align-items-center">
                                                <div class="__img">
                                                    <img loading="lazy" alt="{{ $category->name }}"
                                                         src="{{ getStorageImages(path:$category->icon_full_url, type: 'category') }}">
                                                </div>
                                                <h3 class="text-center fs-13 font-semibold mt-2 letter-spacing-0">{{Str::limit($category->name, 15)}}</h3>
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="d-lg-none">
                            <div class="owl-theme owl-carousel categories--slider mt-3">
                                @foreach($categories as $key => $category)
                                    @if ($key<8)
                                        <div class="text-center m-0 __cate-item w-100">
                                            <a href="{{ route('category-products', ['slug' => $category['slug']]) }}">
                                                <div class="__img mw-100 h-auto">
                                                    <img alt="{{ $category->name }}"
                                                         src="{{ getStorageImages(path: $category->icon_full_url, type: 'category') }}">
                                                </div>
                                                <h3 class="text-center line--limit-2 small mt-2 letter-spacing-0">{{ $category->name }}</h3>
                                            </a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>





    <script>
document.addEventListener('DOMContentLoaded', function () {

    const maker = document.getElementById('maker');
    const model = document.getElementById('model');
    const year = document.getElementById('year');
    const modification = document.getElementById('modification');

    // ================= RESET HELPERS =================
    function resetModel() {
        model.innerHTML = '<option value="">Select Model</option>';
        model.disabled = true;
    }

    function resetYear() {
        year.innerHTML = '<option value="">Select Year</option>';
        year.disabled = true;
    }

    function resetModification() {
        modification.innerHTML = '<option value="">Select Modification</option>';
        modification.disabled = true;
    }

    resetModel();
    resetYear();
    resetModification();

    // ================= MAKER → MODEL =================
    maker.addEventListener('change', function () {
        const makerId = this.value;

        resetModel();
        resetYear();
        resetModification();

        if (!makerId) return;

        model.innerHTML = '<option>Loading...</option>';

        fetch("{{ url('vehicle/models') }}/" + makerId)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">Select Model</option>';
                data.forEach(item => {
                    html += `<option value="${item.id}">${item.name}</option>`;
                });
                model.innerHTML = html;
                model.disabled = false;
            });
    });

    // ================= MODEL → YEAR =================
    model.addEventListener('change', function () {
        const modelId = this.value;

        resetYear();
        resetModification();

        if (!modelId) return;

        year.innerHTML = '<option>Loading...</option>';

        fetch("{{ url('vehicle/years') }}/" + modelId)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">Select Year</option>';
                data.forEach(item => {
                    html += `<option value="${item.id}">${item.year}</option>`;
                });
                year.innerHTML = html;
                year.disabled = false;
            });
    });

    // ================= YEAR → MODIFICATION =================
    year.addEventListener('change', function () {
        const yearId = this.value;

        resetModification();

        if (!yearId) return;

        modification.innerHTML = '<option>Loading...</option>';

        fetch("{{ url('vehicle/modifications') }}/" + yearId)
            .then(res => res.json())
            .then(data => {
                let html = '<option value="">Select Modification</option>';
                data.forEach(item => {
                    html += `<option value="${item.id}">${item.name}</option>`;
                });
                modification.innerHTML = html;
                modification.disabled = false;
            });
    });

});
</script>











@endif
