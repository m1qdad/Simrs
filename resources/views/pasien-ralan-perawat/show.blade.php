@extends('layouts.main')
@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header"><i class="fas fa-file"></i> Registrasi Pasien <b>(Rawat Jalan)</b></div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Tanggal Reg</th>
                <th>No Rawat</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Umur Daftar</th>
                <th>Poliklinik</th>
                <th>Dokter</th>
                <th>Jenis</th>
                <th>Penjamin</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>{{ date('d-m-Y', strtotime($registrasi->tgl_registrasi)) }}</td>
                <td>{{ $registrasi->no_rawat }}</td>
                <td>{{ $registrasi->no_rkm_medis }}</td>
                <td>{{ $registrasi->nm_pasien }}</td>
                <td>{{ Carbon\Carbon::parse($registrasi->tgl_lahir)->diff($registrasi->tgl_registrasi)->format('%y Tahun, %m Bulan, %d Hari') }}</td>
                <td>{{ $registrasi->nm_poli }}</td>
                <td>{{ $registrasi->nm_dokter }}</td>
                <td>{{ $registrasi->status_lanjut }}</td>
                <td>{{ $registrasi->png_jawab }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
    <div class="card">
      <div class="card-body">

        <nav class="mb-2">
          <div class="nav nav-tabs" id="nav-tab" role="tablist">

            <a class="nav-item nav-link @if(Session::get('visible') == 'pemeriksaan') active @endif" id="nav-pemeriksaan-tab" data-toggle="tab" href="#nav-pemeriksaan" role="tab" aria-controls="nav-pemeriksaan" aria-selected="false">Pemeriksaan</a>

            <a class="nav-item nav-link @if(Session::get('visible') == 'perawatan') active @endif" id="nav-perawatan-tab" data-toggle="tab" href="#nav-perawatan" role="tab" aria-controls="nav-perawatan" aria-selected="false">Perawatan</a>

          </div>
        </nav>

        <div class="tab-content" id="nav-tabContent">

          <!--pemeriksaan-->
          <div class="tab-pane fade" id="nav-pemeriksaan" role="tabpanel" aria-labelledby="nav-pemeriksaan-tab">
            <div class="card">
              <div class="card-body">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahPemeriksaan">Tambah</button>
                <!-- Modal Tambah Pemeriksaan-->
                <div class="modal fade" id="tambahPemeriksaan" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Tambah Pemeriksaan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <div class="table-responsive">
                          <table class="table">
                            <thead>
                              <tr>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Umur Daftar</th>
                                <th>Jenis</th>
                                <th>Penjamin</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td>{{ $registrasi->no_rkm_medis }}</td>
                                <td>{{ $registrasi->nm_pasien }}</td>
                                <td>{{ Carbon\Carbon::parse($registrasi->tgl_lahir)->diff(Carbon\Carbon::now())->format('%y Tahun, %m Bulan, %d Hari') }}</td>
                                <td>{{ $registrasi->status_lanjut }}</td>
                                <td>{{ $registrasi->png_jawab }}</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                        <hr>

                        <form action="{{ route('pemeriksaan-ralan-perawat.store') }}" method="post">
                          @csrf

                          <input type="hidden" name="no_rawat" value="{{ $registrasi->no_rawat }}">

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Suhu</label>
                            <div class="col-sm-3">
                              <input type="text" name="suhu" class="form-control">
                            </div>
                            <label class="col-sm-3 col-form-label">Tensi</label>
                            <div class="col-sm-3">
                              <input type="text" name="tensi" class="form-control">
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Nadi</label>
                            <div class="col-sm-3">
                              <input type="text" name="nadi" class="form-control">
                            </div>
                            <label class="col-sm-3 col-form-label">Respirasi</label>
                            <div class="col-sm-3">
                              <input type="text" name="respirasi" class="form-control">
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Tinggi</label>
                            <div class="col-sm-3">
                              <input type="text" name="tinggi" class="form-control">
                            </div>
                            <label class="col-sm-3 col-form-label">Berat</label>
                            <div class="col-sm-3">
                              <input type="text" name="berat" class="form-control">
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Spo2</label>
                            <div class="col-sm-3">
                              <input type="text" name="spo2" class="form-control">
                            </div>
                            <label class="col-sm-3 col-form-label">GCS</label>
                            <div class="col-sm-3">
                              <input type="text" name="gcs" class="form-control">
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Alergi</label>
                            <div class="col-sm-3">
                              <input type="text" name="alergi" class="form-control">
                            </div>
                            <label class="col-sm-3 col-form-label">Lingkar Perut</label>
                            <div class="col-sm-3">
                              <input type="text" name="lp" class="form-control">
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Kesadaran</label>
                            <div class="col-sm-9">
                              <select name="kesadaran" class="form-control">
                                <option value="Alert">Alert</option>
                                <option value="Coma">Coma</option>
                                <option value="Compos Mentis">Compos Mentis</option>
                                <option value="Confusion">Confusion</option>
                                <option value="Pain">Pain</option>
                                <option value="Somnolence">Somnolence</option>
                                <option value="Sopor">Sopor</option>
                                <option value="Unresponsive">Unresponsive</option>
                                <option value="Voice">Voice</option>
                              </select>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Subject</label>
                            <div class="col-sm-9">
                              <textarea name="subject" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Object</label>
                            <div class="col-sm-9">
                              <textarea name="object" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Asesmen</label>
                            <div class="col-sm-9">
                              <textarea name="asesmen" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Plan</label>
                            <div class="col-sm-9">
                              <textarea name="plan" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Instruksi</label>
                            <div class="col-sm-9">
                              <textarea name="instruksi" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Evaluasi</label>
                            <div class="col-sm-9">
                              <textarea name="evaluasi" class="form-control" rows="4"></textarea>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-9">
                              <button type="submit" class="btn btn-primary btn-sm">
                                <i class="far fa-save"></i> Save
                              </button>
                            </div>
                          </div>

                        </form>
                      </div>
                    </div>
                  </div>
                </div>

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
                        <th>#</th>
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
                        <td>
                          <form action="{{ route('pemeriksaan-ralan-perawat.destroy', Crypt::encryptString($data->no_rawat)) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="tgl_perawatan" value="{{ $data->tgl_perawatan }}">
                            <input type="hidden" name="jam_rawat" value="{{ $data->jam_rawat }}">
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to Remove?');">
                              <i class="fas fa-fw fa-trash"></i>
                            </button>
                          </form>
                        </td>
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
          </div>

          <!--perawatan-->
          <div class="tab-pane fade" id="nav-perawatan" role="tabpanel" aria-labelledby="nav-perawatan-tab">
            <div class="card">
              <div class="card-body">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tambahPerawatan">Tambah</button>
                <div class="modal fade" id="tambahPerawatan" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Tambah Perawatan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">

                        <form action="{{ route('perawatan-ralan-perawat.store') }}" method="post">
                          @csrf

                          <input type="hidden" name="no_rawat" value="{{ $registrasi->no_rawat }}">

                          <div class="form-group row">
                            <label class="col-sm-4">Perawatan</label>
                            <div class="col-sm-8">

                              <input type="text" name="perawatan" class="form-control {{ $errors->has('perawatan') ? 'is-invalid' : ''}}" id="nm_perawatan" placeholder="Search...">

                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-4">Kode</label>
                            <div class="col-sm-8">
                              <input type="text" name="kode" class="form-control" id="kd_jenis_prw" readonly>
                            </div>
                          </div>

                          <input type="hidden" name="material" id="material">
                          <input type="hidden" name="bhp" id="bhp">
                          <input type="hidden" name="tarif_tindakan" id="tarif_tindakan">
                          <input type="hidden" name="kso" id="kso">
                          <input type="hidden" name="menejemen" id="menejemen">

                          <div class="form-group row">
                            <label class="col-sm-4">Tarif</label>
                            <div class="col-sm-8">
                              <input type="text" name="tarif" class="form-control" id="tarif" readonly>
                            </div>
                          </div>

                          <div class="form-group row">
                            <label class="col-sm-4"></label>
                            <div class="col-sm-8">
                              <button type="submit" class="btn btn-primary btn-sm">
                                <i class="far fa-save"></i> Save
                              </button>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="table-responsive mt-2">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>Tanggal</th>
                        <th>Nama Perawatan</th>
                        <th>Tarif</th>
                        <th>Petugas</th>
                        <th>#</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($perawatan as $data)
                      <tr>
                        <td>{{ date('d-m-Y', strtotime($data->tgl_perawatan)).' '.$data->jam_rawat }}</td>
                        <td>{{ $data->nm_perawatan }}</td>
                        <td>Rp. {{ number_format($data->biaya_rawat) }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>
                          <form action="{{ route('perawatan-ralan-perawat.destroy', Crypt::encryptString($data->no_rawat)) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="tgl_perawatan" value="{{ $data->tgl_perawatan }}">
                            <input type="hidden" name="jam_rawat" value="{{ $data->jam_rawat }}">
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to Remove?');">
                              <i class="fas fa-fw fa-trash"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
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

    $("#nm_perawatan").autocomplete({
      minLength: 3,
      source: function( request, response ) {
        $.ajax({
          url: "{{ url('/search/perawatan') }}",
          dataType: "json",
          data: {search: request.term},
          success: function(data) {response(data);}
        });
      },
      select: function(event, ui){
        event.preventDefault();
        $("#kd_jenis_prw").val(ui.item.kd_jenis_prw);
        $("#nm_perawatan").val(ui.item.nm_perawatan);
        $("#material").val(ui.item.material);
        $("#bhp").val(ui.item.bhp);
        $("#tarif_tindakan").val(ui.item.total_byrpr);
        $("#kso").val(ui.item.kso);
        $("#menejemen").val(ui.item.menejemen);
        $("#tarif").val(ui.item.total_byrdr);
      },
      focus: function (event, ui) {
        event.preventDefault();
        $("#nm_perawatan").val(ui.item.nm_perawatan);
      }
    }).autocomplete( "instance" )._renderItem = function( ul, item ) {
      return $("<li>")
      .append("<dd><small>" + item.kd_jenis_prw +" | "+ item.nm_perawatan + "</small></dd>")
      .appendTo( ul );
    };

  });
</script>
@endpush