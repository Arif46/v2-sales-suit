var custom={
    data:function(){

        return {
            loading:$.loading(),
            //response:null,
            disabled_submit:false,
            errors_msg:false,
            errors:{}
        }
        
    },
    methods:{
        check_img:function(url, if_fail=false){

            var result=null;

            axios.get(url).then(function(res){
                result=true;
            }).catch(function(error){
                result=false;
            });

            if(result){
                //alert(url);
                return url;
            }

            //alert(if_fail);

            return if_fail;

        },
        moment:function(date=null){
            if(date) return moment(date);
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
        dFormat:function(val){
            return moment(val).format('DD MMM YYYY');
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
            ref.loading.open(3000);

            axios.get(url, {params: params}).then(function(response){

                reference.data=response.data.data;
                ref.loading.close();
                if(typeof callback==='function'){
                    callback();
                }

            }).catch(function(){

                ref.loading.close();
                ref.alert('Sorry!, failed to fetch remote data.');


            });

        },
        fetch_remote:function(url, callback=null, params=null){

            var ref=this;
            ref.loading.open(3000);

            axios.get(url, {params: params}).then(function(response){

                ref.response=response.data;
                ref.loading.close();
                if(typeof callback==='function') callback(response);
                ref.response=null;

            }).catch(function(error){

                let error_message='Sorry!, failed to fetch remote data.';

                if(error.response && error.response.status && error.response.status!=500){
                    if(error.response.data.message){
                        error_message=error.response.data.message;
                    }
                }
                
                ref.loading.close();
                ref.alert(error_message);


            });

        },
        submit_form:function(url, data, callback=null){

            var ref=this;
            ref.disabled_submit=true;

            ref.reset_error();

            ref.loading.open();

            axios({
                method: 'POST',
                url: url,
                data: data,
                config: { headers: {'Content-Type': 'multipart/form-data' }}
            }).then(function(response){

                ref.loading.close();
                ref.disabled_submit=false;
                if(response.data.msg) ref.alert(response.data.msg, 'success');
                if(typeof callback==='function') callback(response);

            }).catch(function (error){

                ref.loading.close();

                ref.disabled_submit=false;

                if(error.response.status==422){

                    ref.errors_msg=true;
                    ref.errors=error.response.data;
                    ref.alert('Sorry!, form submission failed. Enter valid data');

                    /*let html='<ul>';

                    for(let key in ref.errors){
                        if(ref.errors[key][0]) html+='<li>'+ref.errors[key][0]+'</li>';
                    }

                    html+='</ul>';

                    ref.alert(html);*/
                    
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

        }
    }
}