export default {
    data:function(){

        return {
            loading_ajax:$.loading(),
            //response:null,
            disabled_submit:false,
            errors_msg:false,
            errors:{},
            errors_alert:false,
            flat_config:{
                dateFormat:"Y-m-d",
                altInput:true,
                altFormat: 'd M Y'
            }
        }
        
    },
    methods:{
        active:function(condition=false, css_class='active'){
            if(condition) return css_class;
            return '';
        },
        row_exists:function(table){

            if(Array.isArray(table) && table.length) return true;
            return false;

        },
        copy:function(value){
            return Object.assign({}, value);
        },
        moment:function(date=null, fromFormat=null){
            if(date && fromFormat) return moment(date, fromFormat);
            else if(date) return moment(date);
            return moment();
        },
        paginate:function(list, page_size, current_page){

            return list.slice(
                page_size * (current_page-1),
                page_size * current_page
            );
            
        },
        delete_row:function(array, index){
            array.splice(index, 1);
        },
        cn:function(obj, input, if_false='Unavailable'){

            var elements=input.split('.');

            for(var i = 0; i < elements.length; i++){

                if(!obj || !obj.hasOwnProperty(elements[i])){

                  return if_false;

                }

                var obj=obj[elements[i]];
            }

            if(obj) return obj;
            return if_false;

        },
        chk:function(value){
            if(value) return value;
            return 'Unavailable';
        },
        error:function(field){

            let result={
                msg:'',
                state:null
            }

            if(this.errors[field] && this.errors[field][0]){

                result.msg=this.errors[field][0];
                result.state=false;

            }else if(this.errors_msg) result.state=true;

            return result;

        },
        reset_error:function(){

            this.errors_msg=false;
            this.errors={}

        },
        dFormat:function(val, format='DD MMM YYYY'){
            if(val) return moment(val).format(format);
            return null;
        },
        parse_num:function(val){
            if(typeof val=='undefined') return 0.00;
            else if(parseFloat(val)) return parseFloat(val);
            else return 0.00;
        },
        alert:function(msg='Sorry!, try again later.', type='error'){

            new Noty({
                theme:'sunset',
                text: msg,
                type: type,
                timeout:3000
            }).show();
        },
        fetch_resource:function(url, reference, callback=null, params=null){

            var ref=this;
            ref.loading_ajax.open(3000);

            axios.get(url, {params: params}).then(function(response){

                reference.data=response.data.data;
                ref.loading_ajax.close();
                if(typeof callback==='function'){
                    callback();
                }

            }).catch(function(){

                ref.loading_ajax.close();
                ref.alert('Sorry!, failed to fetch remote data.');


            });

        },
        fetch_remote:function(url, callback=null, params=null){

            var ref=this;
            ref.loading_ajax.open(3000);

            axios.get(url, {params: params}).then(function(response){

                ref.response=response.data;
                ref.loading_ajax.close();
                if(typeof callback==='function') callback(response);
                ref.response=null;

            }).catch(function(error){

                let error_message='Sorry!, failed to fetch remote data.';

                if(error.response && error.response.status && error.response.status!=500){
                    if(error.response.data.message){
                        error_message=error.response.data.message;
                    }
                }
                
                ref.loading_ajax.close();
                ref.alert(error_message);


            });

        },
        submit_form:function(url, data=null, callback=null, multipart=false){

            var ref=this;
            ref.disabled_submit=true;

            ref.reset_error();

            ref.loading_ajax.open();

            var axios_config={
                method: 'POST',
                url: url,
                data: data
            }

            if(multipart){
                axios_config.headers={'Content-Type': 'multipart/form-data' }
            }

            axios(axios_config).then(function(response){

                ref.loading_ajax.close();
                ref.disabled_submit=false;
                if(response.data.msg) ref.alert(response.data.msg, 'success');
                if(typeof callback==='function') callback(response);

            }).catch(function (error){

                ref.loading_ajax.close();

                ref.disabled_submit=false;

                if(error.response.status==422){

                    ref.errors_msg=true;
                    ref.errors=error.response.data;
                    ref.alert('Sorry!, form submission failed. Enter valid data');

                    if(ref.errors_alert){

                        let html='<ul>';

                        for(let key in ref.errors){
                            if(ref.errors[key][0]) html+='<li>'+ref.errors[key][0]+'</li>';
                        }

                        html+='</ul>';

                        ref.alert(html);

                    }
                    
                }else if(error.response.status==403 && error.response.data.msg){

                    ref.alert(error.response.data.msg);

                }else ref.alert('Sorry!, form submission failed internal server error.');

            });

        },
        delete_request:function(url, callback){

            var ref=this;

            axios({
                method: 'POST',
                url: url,
                data:{_method:'DELETE'}
            }).then(function(response){

                if(response.data.msg) ref.alert(response.data.msg, 'success');
                if(typeof callback==='function') callback(response);

            }).catch(function (error){

                if(error.response.status==403 && error.response.data.msg){

                    ref.alert(error.response.data.msg);

                }else ref.alert('Sorry!, request submission failed internal server error.');

            });

        },
        laravel_pagination:function(reference, args=null, data=null, callback=null){

            var ref=this;

            var url=reference.path;

            if(args=='previous' && reference.prev_page_url){

                url=reference.prev_page_url;

            }else if(args=='next' && reference.next_page_url){

                url=reference.next_page_url;

            }else if(args=='first'){

                url=reference.first_page_url;

            }else if(args=='last'){

                url=reference.last_page_url;

            }else if(Number.isInteger(args)){
                url+="?page="+args
            }

            ref.fetch_remote(url, function(res){

                if(typeof callback==='function') callback(res);

            }, data);

        }
    }
}
