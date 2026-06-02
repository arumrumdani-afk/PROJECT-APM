@extends('Layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Masyarakat</span>
                            <span class="info-box-number">
                                10
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Kategori Pengaduan</span>
                            <span class="info-box-number">
                                10
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-red elevation-1"><i class="fa fa-retweet"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Laporan Pengaduan</span>
                            <span class="info-box-number">
                                1.000
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span class="info-box-icon bg-green elevation-1"><i class="fa fa-envelope"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">Laporan Baru</span>
                            <span class="info-box-number">
                                200
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            Data Laporan Masuk
                        </div>

                        <div class="row">
                            <div class="col-md-12 col-xs-12">
                                <table id="example5" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tanggal Pengaduan</th>
                                            <th>Judul Pengaduan</th>
                                            <th>Nama Pengadu</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
        </div>
        <!-- /.row -->
    </section>
@endsection
@section('js')
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const table = $('#example5').DataTable({
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            bLengthChange: true,
            bFilter: true,
            bInfo: true,
            processing: true,
            serverSide: true,

            ajax: {
                url: "{{ url('/dataTableLaporan') }}",
                type: "POST",
                data: function (d) {
                    d.filterStatus = $('#filterStatus').val();
                    d.filterKategori = $('#filterKategori').val();
                }
            },

            columnDefs: [
                {
                    targets: "_all",
                    visible: true
                },
                {
                    targets: 0,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    targets: 1,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return row.tanggal_pengaduan;
                    }
                },
                {
                    targets: 2,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return row.judul_pengaduan;
                    }
                },
                {
                    targets: 3,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return row.nama_pelapor;
                    }
                },
                {
                    targets: 4,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return row.nama_kategori;
                    }
                },
                {
                    targets: 5,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return row.status;
                    }
                },
                {
                    targets: 6,
                    className: "text-nowrap",
                    render: function(data, type, row, meta) {
                        return '<a href="/laporanmasuk/detail/' + row.id + '" class="btn btn-primary btn-xs" title="Detail Laporan"><li class="fa fa-list"></li></a>';
                    }
                }
            ]
        });

        $('#filterStatus, #filterKategori').on('change', function () {
            table.ajax.reload();
        });
    </script>
@endsection