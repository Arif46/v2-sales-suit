<template>
    <section>
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            Add Market Country
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body wait-me">
                        <div class="card card-height">
                            <div class="row">
                                <div class="col-md-8"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input style="position:relative" type="text" @input="searchData()" v-model="search" class="form-control form-control-sm" placeholder="search">
                                    </div>
                                    <i title="Remove" class="fa fa-times remove-input-data" @click="fetch_countries()"></i>
                                </div>
                            </div>
                            <div class="row">
                                <table class="table table-bordered list_table">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th>Name</th>
                                            <th>Add</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(row, index) in countries" :key="index">
                                            <td>{{index+1}}</td>
                                            <td>{{row.name}}</td>
                                            <td>
                                                <input type="checkbox" v-model="row.selected" class="checkbox" id="checkbox">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="store_country" class="btn btn-primary btn-xs">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    props: ['base_url', 'api_token', 'company_id'],
    data(){
        return{
            search: '',
            countries: []
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted(){
	   this.fetch_countries();
    },
    methods:{
        fetch_countries(){
            var ref=this;
            ref.search = ''
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_countries');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.countries = []
                let dataArray = res.data.countries
                res.data.market_countries.map((ele)=> {
                    dataArray.map((item)=> {
                        if (item.id == ele.country_id) {
                            item.selected = true
                            ref.countries.push(item)
                            var index = dataArray.indexOf(item);
                            dataArray.splice(index, 1);
                        }
                    })
                })
                ref.countries = ref.countries.concat(dataArray);
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        store_country(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/add_market_country');
            var country_ids = []
            ref.countries.map((item)=> {
                if (item.selected == true) {
                    country_ids.push(item.id)
                }
            })
            var qstr = {
                company_id: ref.company_id,
                country_ids: country_ids
            }

            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.fetch_countries()
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        closeModal(){
            this.$emit('modalClose', true)
        },
        searchData(){
            var ref = this
            var newArray = ref.countries.filter(element => element.name.toString().toLowerCase().includes(ref.search.toString().toLowerCase()));
            ref.countries = newArray
        }
    }
}
</script>

<style scoped>
    .modal.fade.show {
        transition: .3s;
        backdrop-filter: blur(1px);
        background-color: #01223770;
        /* overflow-y: scroll; */
    }
    .remove-input-data{
        position: absolute;
        top: 7px;
        right: 25px;
        color: #8e9fa7;
    }
    .btn.btn-secondary{
        padding: 3px 10px !important;
    }
    .btn.btn-primary{
        padding: 3px 10px !important;
    }
    .card-height{
        height: 400px; 
        overflow-y: scroll;
        margin-bottom: 20px !important;
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
</style>