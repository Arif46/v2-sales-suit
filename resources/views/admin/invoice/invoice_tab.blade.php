<style type="text/css">

.show_report.active{
    background: #2e58a6;
}
.show_report.active a{
    color: #fff;
    border-bottom: none;
}
.show_report a{
    color: #333;
    border-bottom: none;
    display: block;
    font-weight: 600;
}
</style>

<style>
.btn_size {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 8px 10px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 13px;
  margin: 4px 2px;
  cursor: pointer;
  /*width: 16%;*/
  font-weight: 600;
  border-radius: .25rem;
}

.btn_color {
  background-color: white; 
  color: #2e1153; 
  border: 1px solid #2e1153;
}

.btn_size:hover {
    cursor: pointer;
    color: white;
    background-color: #2e1153;
}

.btn_size.active {
    color: white!important;
    background-color: #2e1153 !important;
}

.tab-pane {
    /*height: 145px !important;
    overflow-y: auto;
    min-height: 145px;
    height: auto;*/

    height: auto !important;
    min-height: auto;
}
</style>

<section class="box-white">
    <section class="tabs-section mb-0">
        <div class="full-width">

            <div role="tabpanel" class="tab-pane fade in active show">
                {{-- <h3 style="font-size: 13px; font-weight: bold;margin: 6px 0 13px;color: #625f8b;" id="message">Accounts & Invoice</h3> --}}
                <span class="simple_title_text">Invoice Report <i class="fa fa-info ml-2 tooltips" title="Default showing current year data." style="color: #868e96; font-size: 13px;"></i></span>
                <div class="mt-2" id="tab_data">

                    <a href="{{ route('admin.invoice.invoice-report', 'final-report') }}" class="btn_size btn_color btn_header_row {{ active(route('admin.invoice.invoice-report', 'final-report'), 'active') }}">Final Report</a>

                    <a href="{{ route('admin.invoice.invoice-report', 'yearly-subscriber-details') }}" class="btn_size btn_color btn_header_row {{ active(route('admin.invoice.invoice-report', 'yearly-subscriber-details'), 'active') }}">Yearly Subscriber Details</a>  
                    <a href="{{ route('admin.invoice.invoice-report', 'package-wise-breakdown') }}" class="btn_size btn_color btn_header_row {{ active(route('admin.invoice.invoice-report', 'package-wise-breakdown'), 'active') }}">Package Wise Breakdown</a> 
                </div>
            </div> 

        </div>
    </section>
</section>


<script type="text/javascript">
    $(function(){

      
  });

  $(".expand_student").click(function(){
     $(".expand_student_part").toggle();
     $(".expand_destination_part").hide();
  });

  $('.btn_header_row').click(function(){
    var self = $(this);
    $('.btn_header_row').removeClass('active');
    self.addClass('active');
  });

    


</script>