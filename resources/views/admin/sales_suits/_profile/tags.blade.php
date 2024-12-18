<style type="text/css">
  .tokenfield {height: auto !important;}
</style>

<section class="box-typical box-typical-dashboard panel panel-default">
  <header class="box-typical-header">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-title" id="table_header"> 
            <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-tags"></i> Tags</h3> 
            
        </div>
    </div>
  </header>

  <div class="box-typical-body panel-body custom_blue_scroll" style="background: #fff; height: 272px; overflow-y: auto;overflow-x: hidden;">
    <div class="col-lg-12 col-md-6 col-sm-12 col-xs-12">
      <form action="{{ route('admin.slstes.tag')}}" method="POST">
       {{ csrf_field() }}
       <input type="hidden" name="sales_id" value="{{ $sales_details->id}}">

       {{-- <input type="text" name="tags[]" class="form-control form_control_bb tokenfield" value="@foreach($sales_details->multiTags as $tag){{$tag->tags}}, @endforeach" @if(@$tag->sales_lead_id==$sales_details->id) selected @endif data-fouc> 
        <button type="submit" class="btn btn-success mt-5">Save</button> --}}

        <table>
        <tr class="row_element">  
            <td style="width: 700px;">

              <input  type="text" name="tags[]" class="form-control tokenfield" placeholder="Type tags name" value="@foreach($sales_details->multiTags as $tag){{$tag->tags}}, @endforeach" @if(@$tag->sales_lead_id==$sales_details->id) selected @endif data-fouc/>

            </td> 
        </tr>
        <tr class="mt-2" style="display: block;">
          <td>
                <button type="submit" class="btn btn-sm btn-success">Save</button>
            </td>
        </tr>
      </table>
        </form>
      </div>   
  </div>
</section>

<!-- Tags -->

<script src="{{ asset('/js/tags/tagsinput.min.js')}}"></script>
<script src="{{ asset('/js/tags/tokenfield.min.js')}}"></script>
<script src="{{ asset('/js/tags/form_tags_input.js')}}"></script>
<script src="{{ asset('/js/typeahead.js/typeahead.bundle.min.js')}}"></script>
<script src="{{ asset('/js/typeahead.js/typeahead.jquery.min.js')}}"></script>
<script src="{{ asset('/js/typeahead.js/handlebars.min.js')}}"></script>
 