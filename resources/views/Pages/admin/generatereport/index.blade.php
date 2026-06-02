@extends('layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                Laporan Periode
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="/generatereport/periode" method="GET">
                                <div class="form form-group">
                                    <label for="selectBulan">Pilih Bulan</label>
                                    <select name="selectBulan" id="selectBulan" class="form form-control">
                                        <option value="">-- Pilih Bulan --</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>

                                <div class="form form-group">
                                    <label for="selectTahun">Pilih Tahun</label>
                                    <select name="selectTahun" id="selectTahun" class="form form-control">
                                        <option value="">-- Pilih Tahun --</option>
                                        <option value="2026">2026</option>
                                        <option value="2025">2025</option>
                                        <option value="2024">2024</option>
                                        <option value="2023">2023</option>
                                        <option value="2022">2022</option>
                                    </select>
                                </div>

                                <div class="form form-group">
                                    <label for="selectStatus">Pilih Status</label>
                                    <select name="selectStatus" id="selectStatus" class="form form-control">
                                        <option value="ALL">ALL</option>
                                        <option value="New">New</option>
                                        <option value="Proses">Proses</option>
                                        <option value="Selesai">Selesai</option>
                                        <option value="Ditolak">Ditolak</option>
                                    </select>
                                </div>

                                <div class="form form-group">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <li class="fa fa-print"></li> Cetak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                Laporan Rekap Periode
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="/generatereport/rekap" method="GET">
                                <div class="form form-group">
                                    <label for="selectBulanRekap">Pilih Bulan</label>
                                    <select name="selectBulan" id="selectBulanRekap" class="form form-control">
                                        <option value="">-- Pilih Bulan --</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>

                                <div class="form form-group">
                                    <label for="selectTahunRekap">Pilih Tahun</label>
                                    <select name="selectTahun" id="selectTahunRekap" class="form form-control">
                                        <option value="">-- Pilih Tahun --</option>
                                        <option value="2026">2026</option>
                                        <option value="2025">2025</option>
                                        <option value="2024">2024</option>
                                        <option value="2023">2023</option>
                                        <option value="2022">2022</option>
                                    </select>
                                </div>

                                <div class="form form-group">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <li class="fa fa-print"></li> Cetak
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row -->
    </section>
@endsection
