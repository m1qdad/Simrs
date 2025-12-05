@extends('layouts.main')
@section('content')

<div class="row mb-3">
  <div class="col-md-10">

    <div class="card">
      <div class="card-header"><i class="fas fa-file"></i> Permintaan Resep Dokter <b>(Rawat Inap)</b></div>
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
            url: '{{url('resep_dokter_ranap')}}',
            type: 'POST',
            data: {data : jsonString},
            dataType: 'json',
            success: function(data){
              if(data.status == 'ok'){
                empty();
                alert('Sukses Menyimpan...');
                location.replace("{{url('pasien_ranap/'.Helpers::encryptId($no_rawat)) }}");
              } else {
                alert(data.status);
                location.replace("{{url('pasien_ranap/'.Helpers::encryptId($no_rawat)) }}");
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