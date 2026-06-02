@extends('layouts.layoutadmin')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Laporan Masuk</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 float-right">
                                <label for="selectFilter">Filter Berdasarkan status</label>
                                <select name="filterStatus" id="filterStatus" class="form form-control">
                                    <option value="">-- Filter Status --</option>
                                    <option value="New">New</option>
                                    <option value="Proses">Proses</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Ditolak">Di tolak</option>
                                </select>
                            </div>
                            <div class="col-md-3 float-right">
                                <label for="selectFilter">Filter Berdasarkan Kategori</label>
                                <select name="filterKategori" id="filterKategori" class="form form-control">
                                    <option value="">-- Filter Kategori --</option>
                                    @foreach ($dataKategori as $kategori)
                                        <option value="{{ $kategori->namakategori }}">
                                            {{ $kategori->namakategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <hr>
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
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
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