 
<div class="box-white">
  <div class="row">
    <div class="col">

      <form id="add_token" action="{{ route('api.v1.admin.post-ajax', ['name'=>'add_token']) }}" method="POST">

        <input type="hidden" name="current_url" value="{{ $current_url }}">
        <input type="hidden" name="api_token" value="{{ $api_token }}" />
        <div class="custom-model-main">
          <div class="custom-model-inner">  
              <div class="custom-model-wrap"> 
                  <div class="pop-up-content-wrap">
                     <div class="form-row">
        
                       <div class="form-group col-md-6"> 
                         <label class="form-label-token">Where is the problem?</label>
                         <select class="form-control" name="problem_area_id" id="problem_area_id" required="">
                           <option disabled="" selected="" value=""> Select A Problem Area</option>
                           @foreach($problem_area as $row) 
                            <option value="{{ $row->id}}">{{$row->area}}</option> 
                          @endforeach
                      </select>
                       </div>
                      <div class="form-group col-md-6">
                       <fieldset class="form-group">
                          <label class="form-label-token semibold" for="child_problem_area_id">
                             Choose Section
                          </label>
                          <select id="child_problem_area_id" class="form-control" name="child_problem_area_id" disabled="disabled">
                              <option disabled="" selected="" value="">Choose One..</option>  
                          </select>
                        </fieldset>
                      </div>
                     </div>
                     <div class="form-row">
                       <div class="form-group col-md-12">
                         <label class="form-label-token">What happened</label>
                         <textarea class="form-control what_happened" name="description" rowspan="5" placeholder="Please write down your problem in details."></textarea>
                       </div>
                     </div>
                     <div class="form-row">
                       <div class="form-group col-md-12">
                         <label class="form-label-token">Upload screenshot</label>
                         <input type="file" id="attachment" class="form-control" accept="file_extension|audio/*|video/*|image/*" name="attachment[]" multiple>
                       </div>
                     </div>
                      
                  </div>
                  <div class="row token_footer">
                      <div class="col-md-12">
                          <button type="submit" class="btn btn-inline pull-right applyBtn btn-submit">
                              Save <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i>
                          </button>  
                      </div>
                  </div> 
              </div>  
          </div>  
          
        </div>
      </form>
    </div>
  </div>
</div>
 

<script type="text/javascript">
$(function(){

   var child_problem_areas=@json($child_problem_areas);

   console.log(child_problem_areas);

  $('#problem_area_id').change(function(){ 

   var self=$(this); 
   var id = $(this).val();

   var url="{{ route('v1.admin.child-problem-areas')}}";   

   if(id){

     $("#child_problem_area_id").empty().append(
       '<option value="">Choose One..</option>'
     ).attr('disabled', 'disabled');

     var flitered_child_problem_areas=child_problem_areas.filter(function(row){
       return row.parent_id==id;
     });

     if(flitered_child_problem_areas.length){

       flitered_child_problem_areas=flitered_child_problem_areas.sort(function(a, b){
         return (a.serial > b.serial)? 1:-1;
       });

       $("#child_problem_area_id").removeAttr('disabled');

       flitered_child_problem_areas.forEach(function(row){
         $("#child_problem_area_id").append('<option value="'+row.id+'">'+row.area+'</option>');
       });

     } 
       
   }else{

     $("#child_problem_area_id").empty().append(
       '<option value="">Choose One..</option>'
     ).attr('disabled', 'disabled');

   }   
  });

   $(".token_create").on('click', function() {
     
     $(".custom-model-main").addClass('model-open');
   }); 

   $(".token_close").click(function(){
     $(".custom-model-main").removeClass('model-open');
   });

   $('.cancel_btn').on('click',function(){
     $(".custom-model-main").removeClass('model-open'); 
   });



   $('#add_token').on('submit', function(e){ 

     e.preventDefault();
     var self=this;
     $('.fa-spin').removeClass('d-none');

     ajax_form(self, function(self){  
       //$(self).resetForm();
       $('.fa-spin').addClass('d-none');  
       $(".custom-model-main").removeClass('model-open'); 
       //$(".custom-model-main").addClass('model-open'); 
       window.location.replace("{{ url('admin/support') }}");
     },{spinner:false});

 });



  
}); 
</script>

 