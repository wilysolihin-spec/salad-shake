@extends('backend.admin-master')
@section('content')

<div class="container-full">
    <section class="content">
        <div class="row">
            <div class="col-4">
                <div class="box bl-3 border-primary">
                    <div class="box-header with-border">
                        <h4 class="box-title">Cari Berdasarkan Tanggal
                        </h4>
                    </div>

                    <form action="{{ route('search.bydate') }}" method="POST">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <h5>Pilih Tanggal <span class="text-danger">*</span></h5>
                                <div class="controls">
                                    <input type="date" name="date" class="form-control">
                                    @error('date')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <input type="submit" class="btn btn-info mb-5" value="Cari">
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-4">
                <div class="box bl-3 border-primary">
                    <div class="box-header with-border">
                        <h4 class="box-title">Cari Berdasarkan Bulan
                        </h4>
                    </div>

                    <form action="{{ route('search.bymonth') }}" method="POST">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="month">Pilih Bulan <span class="text-danger">*</span></label>
                                <select name="month" class="form-control" id="">
                                    <option value="" label="pilih bulan"></option>
                                    <option value="January">January</option>
                                    <option value="February">February</option>
                                    <option value="March">Maret</option>
                                    <option value="April">April</option>
                                    <option value="May">Mei</option>
                                    <option value="June">Juni</option>
                                    <option value="July">July</option>
                                    <option value="August">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="October">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="December">Desember</option>
                                </select>
                                @error('month')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="year_name">Pilih Tahun <span class="text-danger">*</span></label>
                                <select name="year_name" class="form-control" id="">
                                    <option label="Pilih Tahun" class="form-control"></option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                    <option value="2028">2028</option>
                                    <option value="2029">2029</option>
                                    <option value="2030">2030</option>
                                    <option value="2031">2031</option>
                                </select>
                                @error('year_name')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="box-footer">
                            <input type="submit" class="btn btn-info mb-5" value="Cari" name="" id="">
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-4">
                <div class="box bl-3 border-primary">
                    <div class="box-header with-border">
                        <h4 class="box-title">Cari Berdasarkan Tahun
                        </h4>
                    </div>

                    <form action="{{ route('search.byyear') }}" method="POST">
                        @csrf
                        <div class="box-body">
                            <div class="form-group">
                                <label for="year">Pilih Tahun <span class="text-danger">*</span></label>
                                <select name="year" class="form-control" id="">
                                    <option label="Pilih Tahun" class="form-control"></option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                    <option value="2028">2028</option>
                                    <option value="2029">2029</option>
                                    <option value="2030">2030</option>
                                    <option value="2031">2031</option>
                                </select>
                                @error('year')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="box-footer">
                            <input type="submit" class="btn btn-info mb-5" value="Cari" name="" id="">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection