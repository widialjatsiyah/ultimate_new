@extends('layouts.app_mobile')
@section('title','Pengajuan Pembelian')

@section('content')

<!-- Content Header (Page header) -->


<!-- Main content -->
<div class="card bg-primary">
    <div class="card-body">
        <span style="font-weight: bolder;"> Pengajuan Pembelian </span>
    </div>
</div>

<section class="content" style="margin-bottom:150px">
    <div class="row">
        <div class="col-md-12">
            <div class="nav-tabs-custom tab-info">
                <ul class="nav nav-tabs justify-content-center">
                    <li class="active">
                        <a href="#menunggu" data-toggle="tab" aria-expanded="true" style="font-size:14px">Menunggu</a>
                    </li>

                    <li>
                        <a href="#disetujui" data-toggle="tab" aria-expanded="true" style="font-size:14px">Disetujui</a>
                    </li>

                    <li>
                        <a href="#ditolak" data-toggle="tab" aria-expanded="true" style="font-size:14px">Ditolak</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane active" id="menunggu">
                        <table class="myTable">
                            <tbody>
                                    @foreach($menunggu as $wait)
                            <tr>
                                <td>
                                    <a href="{{ url('pengajuan-pembelian-detail/'.$wait->id) }}">
                            <div class="row border-top p-3  border-primary ">

                                <div class="col">
                                    <span class="fw-bolder">{{ $wait->supplier_business_name }}</span><br>
                                    <span class="badge bg-info">{{ $wait->ref_no }}</span>
                                </div>
                                <div class="col text-right ">

                                    <span class="fw-bolder">Rp. {{ number_format($wait->final_total) }} </span><br>
                                    <span class="text-mute">{{ date_format(date_create($wait->transaction_date),'d M Y') }}</span>
                                </div>
                            </div>
                        </a>
                                </td>
                            </tr>
                        
                        @endforeach
                            </tbody>
                            
                        </table>
                        
                    </div>
                    <div class="tab-pane " id="disetujui">
                        @foreach($disetujui as $acc)
                        <a href="{{ url('pengajuan-pembelian-detail/'.$acc->id) }}" class="text-success">
                            <div class="row border-top p-3 border-success">
                                <div class="col">
                                    <span>{{ $acc->supplier_business_name }}</span><br>
                                    <span class="badge bg-success">{{ $acc->ref_no }}</span>
                                </div>
                                <div class="col text-right ">

                                    <span class="fw-bolder">Rp. {{ number_format($acc->final_total) }} </span><br>
                                    <span class="text-mute">{{ date_format(date_create($acc->transaction_date),'d M Y') }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    <div class="tab-pane " id="ditolak">
                        @foreach($ditolak as $dt)
                        
                        <a href="{{ url('pengajuan-pembelian-detail/'.$dt->id) }}" class="text-danger">
                            <div class="row border-top p-3">
                                <div class="col">
                                    <span>{{ $dt->supplier_business_name }}</span><br>
                                    <span class="badge bg-red">{{ $dt->ref_no }}</span>
                                </div>
                                <div class="col text-right ">

                                    <span class="fw-bolder">Rp. {{ number_format($dt->final_total) }} </span><br>
                                    <span class="text-mute">{{ date_format(date_create($dt->transaction_date),'d M Y') }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
</section>
<!-- /.content -->

@endsection

@section('javascript')
 <!--<script src="https://cdn.datatables.net/2.2.1/js/dataTables.min.js"></script> -->
<script type="text/javascript">
    $(document).ready(function() {
       
	
    })
</script>
@endsection