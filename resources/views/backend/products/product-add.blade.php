@extends('backend.admin-master')
@section('content')
<div class="container-full">
    <section class="content">
        <div class="box">
            <div class="box- header with-border">
                <h3 class="box-title">Tambah Produk</h3>
            </div>
            <div class="box-body">
                <form method="post" action="{{ route('product.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Nama Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_name" placeholder="Nama Produk" , class="form-control" required>
                                                @error('product_name')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Berat Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="number" name="product_weight" placeholder="Berat Produk" , class="form-control" required>
                                                @error('product_weight')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Kode Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_code" placeholder="Barcode" class="form-control" required>
                                                @error('product_code')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Stok Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="number" name="product_qty" placeholder="Jumlah Stok Produk" class="form-control" required>
                                                @error('product_qty')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Ukuran Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_size" class="form-control" , value="36, 37, 38" data-role="tagsinput" required>
                                                @error('product_size')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Warna Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_color" class="form-control" , value="hitam, biru, merah" required data-role="tagsinput" required=""> @error('product_color')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Harga Produk<span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_price" placeholder="Harga Produk" class="form-control" required="">
                                                @error('product_price')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Harga Setelah Diskon</h5>
                                            <div class="controls"> <input type="text" name="product_discount" class="form-control" id="harga" placeholder="Harga Discount">
                                                @error('product_discount')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                

                                

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <h5>Deskripsi Pendek (Short) <span class="text-danger">*</span></h5>
                                            <div class="controls">
                                                <textarea name="product_short_desc" id="textarea" class="form-control" , required placeholder="Deskripsi Pendek"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <h5>Deskripsi Panjang (Long) <span class="text-danger">*</span></h5>
                                            <div class="controls">
                                                <textarea id="editor1" name="product_long_desc" rows="10" cols="80" required="" placeholder="Deskripsi Panjang">Deskripsi Panjang</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="row">
                                        
                                        <div class="col-md-6">
                                            <h5>Kategori<span class="text-danger"> *</span></h5>
                                            <div class="controls"> <select name="category_id" class="form-control" required>
                                                    <option value="" selected="" disabled="">Pilih
                                                        Kategori </option>
                                                    @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">
                                                        {{ $category->category_name }}</option>
                                                    @endforeach
                                                </select> @error('category_id')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <h5>Sub Kategori <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <select name="subcategory_id" CLASS="form-control" required="">
                                                    <option value="" selected="" disabled="">Pilih
                                                        SubKategori
                                                    </option>
                                                </select> @error('subcategory_id')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>Tag Produk <span class="text-danger"> *</span></h5>
                                            <div class="controls"> <input type="text" name="product_tags" class="form-control" value="hitam, biru, merah" data-role="tagsinput" required="">
                                                @error('product_tags')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="controls">
                                                <fieldset> <input type="checkbox" id="checkbox_2" name="product_promo" value="1"> <label for="checkbox_2">Promo</label> </fieldset>
                                                <fieldset>
                                                    <input type="checkbox" id="checkbox_3" name="new_product" , value="1">
                                                    <label for="checkbox_3">Produk Baru</label>
                                                </fieldset>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="controls">
                                                <fieldset>
                                                    <input type="checkbox" id="checkbox_4" name="new_arrival" , value="1">
                                                    <label for="checkbox_4">Baru Datang</label>
                                                </fieldset>
                                                <fieldset>
                                                    <input type="checkbox" id="checkbox_5" name="best_seller" value="1">
                                                    <label for="checkbox_5">Best Sellers</label>
                                                </fieldset>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>Produk (Thumbnail) <span class="text-danger"> *</span></h5>
                                            <div class="controls">
                                                <input type="file" name="product_thumbnail" class="form-control" id="gambar" required="" onchange="ThumbUrl(this)">
                                                @error('product_thumbnail')
                                                <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                <img src="" id="mainThmb">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>List Produk Galeri <span class="text-danger"> *</span></h5>
                                            <div class="controls"></div>
                                            <input type="file" name="product_gallery[]" class="form-control" multiple id="multiImg" required=""> 
                                            @error('product_gallery')
                                            <span class="text danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row ml-1 mt-4">
                                    <div class="col-md-6">
                                        <img src="" id="Thumb">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row ml-1" id="preview_img"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="text-xs-right">
                            <input type="submit" class="btn btn-md btn-primary mb-5" value="Tambah Produk">
                        </div>
                    </div>
                </form>
            </div>
        </div>
</div>
</section>
</div>


{{-- ajax sub katregori dan subsub kategori --}}
<script type="text/javascript">
    $(document).ready(function() {

        // Saat kategori dipilih
        $('select[name="category_id"]').on('change', function() {
            var category_id = $(this).val();
            if (category_id) {
                $.ajax({
                    url: "{{ url('/category/subcategory/ajax') }}/" + category_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('select[name="subsubcategory_id"]').html('');
                        var subcatSelect = $('select[name="subcategory_id"]');
                        subcatSelect.empty();

                        $.each(data, function(key, value) {
                            subcatSelect.append('<option value="' + value.id + '">' + value.subcategory_name + '</option>');
                        });

                        // ✅ Jika hanya satu subkategori, trigger change untuk load sub-subkategori
                        if (data.length === 1) {
                            subcatSelect.trigger('change');
                        }
                    }
                });
            } else {
                alert('Kategori tidak valid');
            }
        });

        // Saat subkategori dipilih
        $('select[name="subcategory_id"]').on('change', function() {
            var subcategory_id = $(this).val();
            if (subcategory_id) {
                $.ajax({
                    url: "{{ url('/category/sub-subcategory/ajax') }}/" + subcategory_id,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var subsubcatSelect = $('select[name="subsubcategory_id"]');
                        subsubcatSelect.empty();
                        $.each(data, function(key, value) {
                            subsubcatSelect.append('<option value="' + value.id + '">' + value.subsubcategory_name + '</option>');
                        });
                    }
                });
            } else {
                alert('Subkategori tidak valid');
            }
        });
    });
</script>

{{-- ajax foto thumbnail --}}
<script type="text/javascript">
    function ThumbUrl(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#Thumb').attr('src', e.target.result).width(150).height(150);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

</script>

{{-- ajax gelery foto --}}
<script type="text/javascript">
    $(document).ready(function() {
        $('#multiImg').on('change', function() {
            if (window.File && window.FileReader && window.FileList && window.Blob) {
                var data = $(this)[0].files;

                $.each(data, function(index, file) {
                    if (/(\.|\/)(gif|jpe?g|png)$/i.test(file.type)) {
                        var fRead = new FileReader();
                        fRead.onload = (function(file) {
                            return function(e) {
                                var img = $('<img/>').addClass('thumb').attr('src', e.target.result).width(75).height(75);
                                $('#preview_img').append(img);
                            };
                        })(file);
                        fRead.readAsDataURL(file);
                    }
                });

            } else {
                alert("Your browser doesn't support File Api");
            }
        });
    });

</script>

@endsection
