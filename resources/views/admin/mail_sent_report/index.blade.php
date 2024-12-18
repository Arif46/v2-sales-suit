@push('title')Mail Sent Report || @endpush
@extends('admin.layouts.admin')

@section('content')
@push('css-head') 
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-select/bootstrap-select.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

<style type="text/css">

    body{
      font-family: 'Proxima Nova', sans-serif;
    }
    .pagination {
       display: inline-flex;
    }
    .pagination li{ 
        padding: 3px 7px;
    }
    .pagination li.active{
        background: #00a8ff; 
        color: #fff;
        border-radius: 3px;
    }

    .btn_search {
        background-color: #00a1f3 !important;
        border-width: 1px !important;
        border-color: #00a1f3 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 28px;
    }
    .btn_search:hover {
        background-color: #fff !important;
        border-color: #00a1f3 !important;
        color: #00a1f3 !important;
    }
 

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    }  
</style>
@endpush
<div class="page-content" style="padding-top: 50px;">
    <div class="container-fluid">

         <div class="col-lg-12 mt-5">
          <section class="card">
            <div class="card-header">
            Mail Sent Report 
             
            </div>
            <div class="card-block">
              <form id="filter_form" action="{{ url()->current() }}" method="GET"> 
                  <div class="col"> 
                     <div class="row"> 
                      <fieldset class="form-group">
                          <label class="form-label">
                               Date
                          </label>
                          <div class="input-group dateNicon">
                              <input type="text" class="form-control fromDate" name="from" id="from" placeholder="From" data-validation="required" autocomplete="off" value="{{ fDate(old('from'),'d-m-Y')}}">
                              <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                              </span>
                          </div>
                      </fieldset>
                      <fieldset class="form-group dateNicon ml-1">
                        <label class="form-label semibold" style="color: #fff !important;">
                            To
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control toDate" name="to" id="to" placeholder="To" data-validation="required" autocomplete="off" value="{{ fDate(old('to'),'d-m-Y')}}">
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset> 

                    <fieldset class="form-group ml-2" style="width: 20%;">
                         <label class="form-label semibold">
                           Office
                        </label>
                         <select class="form-control" data-placeholder="Select A Office" name="office_id" style="width: 100%; height: 38px;">
                            <option value="">Choose</option>
                           @foreach($office as $row)
                            <option value="{{$row->id}}" @if(old('office_id')==$row->id) selected @endif>
                                {{$row->name}}
                            </option>
                            @endforeach 
                        </select>
                      </fieldset>  

                     <fieldset class="form-group mt-4 ml-2" style="text-align: right;"> 
                        <button type="submit" class="btn btn_search btn-block" style="margin-top: 5px;">Search</button>  
                    </fieldset>
                  </div>
                </div> 
              </form>
            </div>
          </section>
          </div>
          @if($mail_sent_count->isNotEmpty())    
           <div class="col-lg-12">
           <section class="card">
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr> 
                  <th width="10%">Office Name</th>
                  <th width="15%">Country</th>
                  <th width="15%">Email</th> 
                  <th width="10%">Total Mail Sent</th> 
                </tr>
                </thead>
                <tbody>
                  @foreach($mail_sent_count as $key=>$row)
                    <tr> 
                        <td class="text-left font-weight-bold">
                          {{ $row->offices->name }} <br/>
                          @if($row->offices->officetype=='Branch Office')
                          <span class="badge badge-info"> Branch</span>
                          @elseif($row->offices->officetype=='Head Office')
                          <span class="badge badge-success"> Head Office</span> 
                          @endif

                        </td>  
                        <td class="text-left">

                          <img class="img-responsive" src="{{flag_url(cn($row,'country.iso_3166_2','#'))}}" alt="{{ $row->country->full_name }}"  title="" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{no_img()}}'" style="width: 20px;height: 14px;margin-right: 3px;">
                          {{ $row->country->name }}
                           
                        </td> 

                        <td>
                          @php 

                            $primary_email =model('OfficeEmailSetting')::where(
                                  'is_primary',1
                                )->where('office_id', $row->office_id)->first(); 
                          @endphp

                          {{ $primary_email->sender_email }}
                          
                        </td> 
                         
                        <td class="text-center">
                          @php  
                             $total_mail_sent = model('MailCounter')::where('office_id', $row->office_id)->sum('email_sent');  
                          @endphp 
                            {{ @$total_mail_sent }}
                        </td>
                    </tr>
                    @endforeach
                </tbody> 
              </table>

              <br/>
                <div class="text-center pagaination float-left">
                   {{ $mail_sent_count->appends(request()->all())->links() }}
                </div>
            </div>
          </section>
        </div> 
        @endif  
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
     <script src="{{ asset('/assets/js/lib/bootstrap-select/bootstrap-select.min.js')}}"></script>
    <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            // $('.table').DataTable(); 
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
        }); 

        $(function(){
          $(".fromDate,.toDate").flatpickr({
              dateFormat:"d-m-Y",
            });
        });
       
    </script>

    
    @if ($message = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('success',msg);
        });
    </script>
    @endif 
    @include('admin.elements.info_modal')
@endpush
@endsection