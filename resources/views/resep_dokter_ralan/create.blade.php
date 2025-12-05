@extends('layouts.main')
@section('content')

<div class="row mb-3">
  <div class="col-md-10">

    <div class="card mb-2">
      <div class="card-header"><i class="fas fa-file"></i> Registrasi Pasien <b>(Rawat Jalan)</b></div>
      <div class="card-body">
        <table class="table">
          <thead>
            <tr>
              <th>No Rawat</th>
              <th>Tanggal</th>
              <th>RM Baru</th>
              <th>RM Lama</th>
              <th>Nama Pasien</th>
              <th>Umur Daftar</th>
              <th>Jenis</th>
              <th>Penjamin</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{{ $registrasi->no_rawat }}</td>
              <td>{{ date('d-m-Y', strtotime($registrasi->tgl_registrasi)) }}</td>
              <td>{{ $registrasi->no_rkm_medis }}</td>
              <td>{{ $registrasi->nip }}</td>
              <td>{{ $registrasi->nm_pasien }}</td>
              <td>{{ Carbon\Carbon::parse($registrasi->tgl_lahir)->diff($registrasi->tgl_registrasi)->format('%y Tahun, %m Bulan, %d Hari') }}</td>
              <td>{{ $registrasi->status_lanjut }}</td>
              <td>{{ $registrasi->png_jawab }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card mb-2">
      <div class="card-header"><i class="fas fa-file"></i> Pemeriksaan TTV <b>(Rawat Jalan)</b></div>
      <div class="card-body">

        <div class="table-responsive mt-2">
          <table class="table table-condensed">
            <thead>
              <tr>
                <th>SOAP</th>
                <th>Tanggal</th>
                <th>Suhu (°C)</th>
                <th>Tensi (mmHg)</th>
                <th>Nadi</th>
                <th>Respirasi</th>
                <th>Tinggi (Cm)</th>
                <th>Berat (Kg)</th>
                <th>Spo2</th>
                <th>GCS</th>
                <th>Alergi</th>
                <th>L.P</th>
                <th>Kesadaran</th>
                <th>Petugas</th>
              </tr>
            </thead>

            <tbody>
              @php $no = 1; @endphp
              @foreach($pemeriksaan as $data)
              <tr data-toggle="collapse" data-target="#demo{{ $no }}" class="accordion-toggle">
                <td>
                  <button class="btn btn-default btn-xs"><i class="fa fa-eye"></i></button>
                </td>
                <td>{{ date('d-m-Y', strtotime($data->tgl_perawatan)) . ' ' . $data->jam_rawat }}</td>
                <td>{{ $data->suhu_tubuh }}</td>
                <td>{{ $data->tensi }}</td>
                <td>{{ $data->nadi }}</td>
                <td>{{ $data->respirasi }}</td>
                <td>{{ $data->tinggi }}</td>
                <td>{{ $data->berat }}</td>
                <td>{{ $data->spo2 }}</td>
                <td>{{ $data->gcs }}</td>
                <td>{{ $data->alergi }}</td>
                <td>{{ $data->lingkar_perut }}</td>
                <td>{{ $data->kesadaran }}</td>
                <td>{{ $data->nama }}</td>
              </tr>

              <tr>
                <td colspan="15" class="hiddenRow">
                  <div class="accordian-body collapse" id="demo{{ $no }}"> 
                    <table>
                      <tbody>
                        <tr>
                          <th>Subject</th>
                          <td>: {{ $data->keluhan }}</td>
                        </tr>
                        <tr>
                          <th>Object</th>
                          <td>: {{ $data->pemeriksaan }}</td>
                        </tr>
                        <tr>
                          <th>Asesmen</th>
                          <td>: {{ $data->penilaian }}</td>
                        </tr>
                        <tr>
                          <th>Plan</th>
                          <td>: {{ $data->rtl }}</td>
                        </tr>
                        <tr>
                          <th>Instruksi</th>
                          <td>: {{ $data->instruksi }}</td>
                        </tr>
                        <tr>
                          <th>Evaluasi</th>
                          <td>: {{ $data->evaluasi }}</td>
                        </tr>
                        <tr>
                          <td colspan="2"></td>
                        </tr>
                      </tbody>
                    </table>
                  </div> 
                </td>
              </tr>
              @php $no++; @endphp
              @endforeach
            </tbody>
          </table>

        </div>

      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="fas fa-file"></i> Permintaan Resep Dokter <b>(Rawat Jalan)</b></div>
      <div class="card-body">

        <input type="hidden" name="no_rawat" value="{{ $no_rawat }}" id="no_rawat">

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Nama Obat</label>
          <div class="col-md-8">
            <input type="text" name="nama_obat" class="form-control nama_obat" value="{{ old('nama_obat') }}" id="nama_obat" placeholder="Search...">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Kode</label>
          <div class="col-md-8">
            <input type="text" name="kode_obat" class="form-control kode_obat" value="{{ old('kode_obat') }}" id="kode_obat" readonly="">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Harga</label>
          <div class="col-md-8">
            <input type="text" name="harga_obat" class="form-control harga_obat" value="{{ old('harga_obat') }}" id="harga_obat" readonly="">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Stok Obat</label>
          <div class="col-md-8">
            <input type="text" name="stok_obat" class="form-control stok_obat" value="{{ old('stok_obat') }}" id="stok_obat" readonly="">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Jumlah Obat</label>
          <div class="col-md-8">
            <input type="text" name="jumlah_obat" class="form-control jumlah_obat" value="{{ old('jumlah_obat') }}" id="jumlah_obat">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label">Aturan Pakai</label>
          <div class="col-md-8">
            <input type="text" name="aturan_pakai" class="form-control aturan_pakai" value="{{ old('aturan_pakai') }}" id="aturan_pakai">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-md-4 col-form-label"></label>
          <div class="col-md-8">
            <button type="submit" class="btn btn-primary btn-sm" onClick="add()">
              <i class="fas fa-shopping-cart"></i> Tambah Item 
            </button>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <i class="fas fa-list"></i> List
            <button class="btn btn-danger btn-sm float-right" onClick="empty()"><i class="fas fa-trash"></i> Hapus Semua</button>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table mt-2">
                <thead>
                  <tr>
                    <th>Kode</th>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th>Stok Obat</th>
                    <th>Jumlah Obat</th>
                    <th>Aturan Pakai</th>
                    <th>#</th>
                  </tr>
                </thead>
                <tbody id="cartTableBody"></tbody>
              </table>
            </div>
          </div>
          <div class="card-footer">
            <button class="btn btn-info btn-sm float-right" id="simpan">
              <i class="fas fa-receipt"></i> Simpan
            </button>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">

  $(document).ready(function() {

    $("#nama_obat").autocomplete({
      source  : function( request, response ) {
        $.ajax({
          url: "{{ url('/search/obat') }}",
          dataType: "json",
          data: {search: request.term},
          success: function(data) {response(data);}
        });
      },
      minLength: 3,
      select:function(event, ui){
        event.preventDefault();
        $("#nama_obat").val(ui.item.nama_brng);
        $("#kode_obat").val(ui.item.kode_brng);
        $("#harga_obat").val(ui.item.ralan);
        $("#stok_obat").val(ui.item.stok);
      },
      focus: function(event, ui) {
        event.preventDefault();
        $("#nama_obat").val(ui.item.nama_brng);
      }
    }).autocomplete("instance")._renderItem = function(ul, item) {
      return $("<li>")
      .append("<dl><dt>" + item.nama_brng + "</dt>Harga:" + item.ralan.toLocaleString('en-US') + " | Stok:" + item.stok + " | Depo:" + item.nm_bangsal + "</dl>")
      .appendTo( ul );
    };

    show();

    $('#simpan').on("click",function(){
      if (confirm('Yakin Simpan ?')) {
        if (localStorage.getItem('cartResepDokter')) {
          var cartResepDokter = JSON.parse(localStorage.getItem('cartResepDokter'));
          var arr = [];
          cartResepDokter.forEach(function (item) {
            var cartItem = JSON.parse(item);
            arr.push([
              cartItem.no_rawat,
              cartItem.kode_obat, 
              cartItem.nama_obat,
              cartItem.harga_obat, 
              cartItem.stok_obat,
              cartItem.jumlah_obat,
              cartItem.aturan_pakai,
            ]);
          });
          var jsonString = JSON.stringify(arr);
          $.ajax({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: '{{ route('resep-dokter-ralan.store')}}',
            type: 'POST',
            data: {data : jsonString},
            dataType: 'json',
            success: function(data){
              if(data.status == 'ok'){
                empty();
                alert('Sukses Menyimpan...');
                location.replace("{{url('pasien_ralan/'.Helpers::encryptId($no_rawat)) }}");
              } else {
                alert('Gagal Menyimpan...');
                location.replace("{{url('pasien_ralan/'.Helpers::encryptId($no_rawat)) }}");
              }
            }
          });
        }else{
          alert('Cart Empty!');
        }
      }else{
        console.log('no');
      }
    });
  });

  function add() {
    var no_rawat      = $("#no_rawat").val();
    var kode_obat     = $("#kode_obat").val();
    var nama_obat     = $("#nama_obat").val();
    var harga_obat    = $('#harga_obat').val();
    var stok_obat     = $('#stok_obat').val();
    var jumlah_obat   = $('#jumlah_obat').val();
    var aturan_pakai  = $('#aturan_pakai').val();
    if(no_rawat=='' || kode_obat=='' || nama_obat=='' || harga_obat=='' || stok_obat==''|| jumlah_obat==''|| aturan_pakai==''){
      alert("Parameter ada yang kosong!");
    } else if (parseInt(jumlah_obat) > parseInt(stok_obat)) {
      alert("Stok Obat Tidak Cukup!"); 
    } else {
      var cartItem = {
        no_rawat: no_rawat,
        kode_obat: kode_obat,
        nama_obat: nama_obat,
        harga_obat: harga_obat,
        stok_obat: stok_obat,
        jumlah_obat: jumlah_obat,
        aturan_pakai: aturan_pakai,
      };
      var cartItemJSON = JSON.stringify(cartItem);
      var cartArray = new Array();
      if (localStorage.getItem('cartResepDokter')) {
        cartArray = JSON.parse(localStorage.getItem('cartResepDokter'));
      }
      cartArray.push(cartItemJSON);
      var cartJSON = JSON.stringify(cartArray);
      localStorage.setItem('cartResepDokter', cartJSON);
      $("#kode_obat").val('');
      $('#nama_obat').val('');
      $('#harga_obat').val('');
      $('#stok_obat').val('');
      $('#jumlah_obat').val('');
      $('#aturan_pakai').val('');
    }
    show();
  }

  function show() {
    var cartRowHTML = "";
    if (localStorage.getItem('cartResepDokter')) {
      var cartResepDokter = JSON.parse(localStorage.getItem('cartResepDokter'));
      itemCount = cartResepDokter.length;
      cartResepDokter.forEach(function (item, i) {
        var cartItem = JSON.parse(item);
        cartRowHTML += "<tr>" +
        "<td>" + cartItem.kode_obat + "</td>" +
        "<td>" + cartItem.nama_obat + "</td>" +
        "<td>" + new Intl.NumberFormat('id-ID', {
          style: 'currency',
          currency: 'IDR',
          minimumFractionDigits: 0,
        }).format(cartItem.harga_obat) + "</td>" +
        "<td>" + cartItem.stok_obat + "</td>" +
        "<td>" + cartItem.jumlah_obat + "</td>" +
        "<td>" + cartItem.aturan_pakai + "</td>" +
        "<td>" + "<a class='btn btn-secondary btn-sm' onClick='remove(" + i + ")'>Hapus</a>" + "</td>" +
        "</tr>";
      });
    }
    $('#cartTableBody').html(cartRowHTML);
  }

  function empty() {
    if (localStorage.getItem('cartResepDokter')) {
      localStorage.removeItem('cartResepDokter');
      show();
    }
  }

  function remove(index) {
    if (localStorage.getItem('cartResepDokter')) {
      var items = JSON.parse(localStorage.getItem('cartResepDokter'));
      if (items.length > 1) {
        items.splice(index, 1);
        localStorage.setItem('cartResepDokter', JSON.stringify(items));
      } else {
        empty();
      }
      show();
    }
  }

</script>
@endpush