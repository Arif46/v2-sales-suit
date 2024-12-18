<style></style>

<template>
<div>
	<div class="row">
        <div class="col pr-0">
            <section class="box-typical panel panel-default scrollable">
            <header class="box-typical-header">
                <div class="tbl-row">
                    <div class="tbl-cell tbl-cell-title">
                        <h3>Market Countries</h3>
                    </div>
                    <div class="tbl-cell tbl-cell-title">
                        <input type="text" class="form-control form-control-sm" placeholder="Search Country" v-model="country_search_term"/>
                    </div>
                </div>
            </header>
            <div class="panel-body">
                <div class="table-responsive fixed_height_scroll iecc_scroll">
                    <ul class="tbl_body">

                        <li class="full_line" v-for="(row, index) in filtered_market_countries">
                            <div class="w_70">
                            <img :src="flag_url(row.flag)"/>
                            <span v-html="row.name"></span>
                            </div>
                            <div class="w_30">
                                <i class="fa fa-arrow-right text-success hand fa-lg status" aria-hidden="true" v-on:click="configure_market_country(row)"></i>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            </section>
        </div>

        <div class="col pr-0">
            <section class="box-typical panel panel-default scrollable">
            <header class="box-typical-header">
                <div class="tbl-row">
                    <div class="tbl-cell tbl-cell-title">
                        <h3>Assigned Market Countries</h3>
                    </div>
                    <div class="tbl-cell tbl-cell-title text-center">
                        <input type="text" class="form-control form-control-sm" placeholder="Search Country" v-model="assigned_country_search_term"/>
                    </div>
                </div>
            </header>
            <div class="panel-body">
                <div class="table-responsive fixed_height_scroll iecc_scroll">
                    <ul class="tbl_body">

                        <li class="full_line" v-for="(row, index) in filtered_assigned_market_countries">
                            <div class="w_70">
                            <img :src="flag_url(row.flag)"/>
                            <span v-html="row.name"></span>
                            </div>
                            <div class="w_30">
                                <i class="fa fa-times text-danger hand fa-lg status" aria-hidden="true" v-on:click="configure_market_country(row, false)"></i>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
            </section>
        </div>
    </div>
</div>
</template>

<script>
    export default {
    	props:['baseUrl'],
    	data:function(){
    		return {
    			country_search_term:'',
    			assigned_country_search_term:'',
    			resource:{
					not_assigned_countries:[],
    				assigned_countries:[]
    			}
    		}
    	},
    	methods:{
    		flag_url:function(name){
    			return this.baseUrl+'/assets/img/flags/1x1/'+name+'.svg';
    		},
    		reset_data:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/ajax-get/resource_to_configure_market_countries", function(res){
    				ref.resource=res.data;
    			});

    		},
    		configure_market_country:function(row, status=true){

    			var ref=this;

    			ref.submit_form(ref.baseUrl+'/agent/ajax-form/update_company_market_country_status', {
    				status: status,
    				id: row.id
    			}, function(res){
    				ref.reset_data();
    			});

    			/*
    			if(status){
    				ref.resource.assigned_countries.push(row);

    				var index=ref.resource.not_assigned_countries.findIndex(function(inner_row){
    					return inner_row.id==row.id;
    				});

    				ref.resource.not_assigned_countries.splice(index, 1);

    			}else{

    				ref.resource.not_assigned_countries.push(row);

    				var index=ref.resource.assigned_countries.findIndex(function(inner_row){
    					return inner_row.id==row.id;
    				});

    				ref.resource.assigned_countries.splice(index, 1);

    			}
    			*/

    		}
    	},
    	computed:{
    		filtered_market_countries:function(){

    			var ref=this;

    			var countries=ref.resource.not_assigned_countries;

    			if(ref.country_search_term){
    				var countries=ref.resource.not_assigned_countries.filter(function(row){
    					return row.name.toLowerCase().includes(
    						ref.country_search_term.toLowerCase()
    					);
    				});
    			}

    			return countries;

    		},
    		filtered_assigned_market_countries:function(){

    			var ref=this;

    			var countries=ref.resource.assigned_countries;

    			if(ref.assigned_country_search_term){
    				var countries=ref.resource.assigned_countries.filter(function(row){
    					return row.name.toLowerCase().includes(
    						ref.assigned_country_search_term.toLowerCase()
    					);
    				});
    			}

    			return countries;

    		}
    	},
    	created:function(){
    		var ref=this;
    		ref.reset_data();
    	}
    }
</script>
