@extends('layouts.layoutadmin')

@section('content')
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Profile</h3>

                        <a href="/profile" class="btn float-right btn-outline-warning btn-md">
                            <li class="fa fa-undo"></li> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/profile/update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-sm-12">
                                    <div class="card-tabs">
                                        <div class="card-header p-0 pt-1 border-bottom-0">
                                            <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="custom-tabs-three-home-tab"
                                                        data-toggle="pill" href="#custom-tabs-three-home" role="tab"
                                                        aria-controls="custom-tabs-three-home" aria-selected="true">
                                                        Detail Profile
                                                    </a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="custom-tabs-three-profile-tab"
                                                        data-toggle="pill" href="#custom-tabs-three-profile" role="tab"
                                                        aria-controls="custom-tabs-three-profile" aria-selected="false">
                                                        Ganti Password
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="card-body">
                                            <div class="tab-content" id="custom-tabs-three-tabContent">

                                                <div class="tab-pane fade show active" id="custom-tabs-three-home"
                                                    role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">

                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-12">
                                                            <div class="form-group">
                                                                <label for="textNik">NIK</label>
                                                                <input type="text" name="textNik" id="textNik"
                                                                    class="form-control"
                                                                    value="{{ $dataProfile->nik }}">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="textNama">Nama</label>
                                                                <input type="text" name="textNama" id="textNama"
                                                                    class="form-control"
                                                                    value="{{ $dataProfile->nama }}">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="selectJenisKelamin">Jenis Kelamin</label>
                                                                <select name="selectJenisKelamin" id="selectJenisKelamin"
                                                                    class="form-control">
                                                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                                                    <option value="Laki-laki" {{ $dataProfile->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                                                        Laki-laki
                                                                    </option>
                                                                    <option value="Perempuan" {{ $dataProfile->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                                                        Perempuan
                                                                    </option>
                                                                </select>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="textNoTelepon">No Telepon</label>
                                                                <input type="text" name="textNoTelepon" id="textNoTelepon"
                                                                    class="form-control"
                                                                    value="{{ $dataProfile->no_telepon }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-12">
                                                            <div class="form-group">
                                                                <label for="textAlamat">Alamat</label>
                                                                <textarea name="textAlamat" id="textAlamat"
                                                                    class="form-control" rows="2">{{ $dataProfile->alamat }}</textarea>
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="textEmail">Email</label>
                                                                <input type="email" name="textEmail" id="textEmail"
                                                                    class="form-control"
                                                                    value="{{ $dataProfile->email }}">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Jabatan</label>
                                                                <input type="text" class="form-control"
                                                                    value="{{ ucfirst($dataProfile->role) }}" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-success btn-md">
                                                                <li class="fa fa-save"></li> Simpan Profile
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="custom-tabs-three-profile"
                                                    role="tabpanel" aria-labelledby="custom-tabs-three-profile-tab">

                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-12">
                                                            <div class="form-group">
                                                                <label for="textPassword">Password Baru</label>
                                                                <input type="password" name="textPassword"
                                                                    class="form-control" id="textPassword">
                                                            </div>

                                                            <div class="form-group">
                                                                <label for="textNewPassword">Konfirmasi Password</label>
                                                                <input type="password" name="textNewPassword"
                                                                    class="form-control" id="textNewPassword">
                                                            </div>

                                                            <div class="form-group">
                                                                <button type="submit" class="btn btn-success btn-md">
                                                                    <li class="fa fa-save"></li> Ubah Password
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection