import $ from 'jquery';
import Noty from 'noty';

import waitMe from './waitMe.min.js';
import Hashids from 'hashids'
import moment from 'moment';

waitMe($);

/*
$.ajaxSetup({
	headers:{
		'Api-Token': process.env.VUE_APP_API_TOKEN,
		'Access-Control-Allow-Origin': '*'
	}
});

var base_url=process.env.VUE_APP_API_URL;
*/

export default {
	props:['base_url', 'api_token'],
	methods:{
		no_img: function(uri='assets/img/placeholder.png'){
			return this.url(uri);
		},
		// url: function(path, base_url=null){

		// 	if(!base_url){
		// 		base_url=this.base_url;
		// 	}

		// 	return `${base_url}/${path}`;

		// },
		apiUrl: function(path, base_url=null){

			if(!base_url){
				base_url=this.base_url;
			}

			return `${base_url}/${path}`;

		},
		// apiUrl: function(path){
		// 	return `${this.api_url}/${path}`;
		// },
		jq:function(){
			return $;
		},
		alert:function(msg='No message specified', type='success', callback=null){

			new Noty({
				theme:'sunset',
				text: msg,
				type: type,
				timeout:1500,
				callbacks:{
					afterClose: callback
				}
			}).show();

		},
		err_msg:function(err){

			var msg="Request failed to process, try again later.";

			if(err.responseJSON && err.responseJSON.msg){
				msg=err.responseJSON.msg;
			}else if(err.message){
				msg=err.message;
			}

			return msg;

		},
		catch_alert: async function(err, callback=null){

			this.alert(err.message, 'error', callback);

		},
		cn:function(obj, input, if_false=''){

			var elements=input.split('.');

			for(var i = 0; i < elements.length; i++){

				if(!obj || !obj[elements[i]]){

					return if_false;

				}

				obj=obj[elements[i]];
			}

			if(obj) return obj;
			return if_false;

		},
		ajax_setup:function(jwt_auth=false){

			var ref=this;
			var api_token='';
			if(ref.api_token){
				api_token=ref.api_token
			}else if(localStorage.getItem('api_token')){
				api_token=localStorage.getItem('api_token');
			}

			var jwt_token=localStorage.getItem('jwt_token');
			var token=(jwt_auth && jwt_token)?jwt_token:api_token;
			var headers={
				'Authorization': 'Bearer '+token,
				'Access-Control-Allow-Origin': '*',
				'App-Url': ref.base_url?ref.base_url:'#'
			};

			//if(ref.api_key) headers['Api-Key']=ref.api_key;

			ref.jq().ajaxSetup({
				headers: headers
			});

		},
		ajax_headers_setup:function(jwt_auth=false){

			var ref=this;
			var headers={
				'Authorization': 'Bearer '+ref.api_token,
				'Access-Control-Allow-Origin': '*',
				'App-Url': ref.base_url?ref.base_url:'#'
			};

			//if(ref.api_key) headers['Api-Key']=ref.api_key;

			ref.jq().ajaxSetup({
				headers: headers
			});

		},
		limit_str: function(str, limit=20, alt_str='...'){
			return str.length>limit?str.substring(0, limit-3)+alt_str:str;
		},
		
		replace_str: function(str){ 
            var i, frags = str.split('_'); 
			for (i=0; i<frags.length; i++) {
				frags[i] = frags[i].charAt(0).toUpperCase() + frags[i].slice(1);
			}
			return frags.join(' ');
		},

		wait_me: function(selector, config=null){

			var jq=this.jq();

			if(config){

				jq(selector).waitMe(config);

			}else{

				jq(selector).waitMe({
					effect: 'facebook',
					//color: '#000',
					text: 'Please! Wait ...'
				});

			}

		},
		clone: function(value){

			return Object.assign({}, value);

		},
		setup_urls: function(){
			this.base_url=this.base_url;
			this.api_token=this.api_token;
			//this.api_url=this.$store.state.api_url;
			//this.api_key=this.$store.state.api_key;
		},
        avatarText: function (value) {
            var matches = value.match(/\b(\w)/g);
			
			if (matches.length == 1) {
				return value.substring(0, 2).toLocaleUpperCase()
			} else {
				const data = matches.filter((item, index) => {
					if (index < 2) {
						return Object.assign({}, item)
					}
				})
				return data.join(''); 
			}
        },
        avatarText4: function (value) {
            var matches = value.match(/\b(\w)/g);
			
			if (matches.length == 1) {
				return value.substring(0, 2).toLocaleUpperCase()
			} else {
				const data = matches.filter((item, index) => {
					if (index < 4) {
						return Object.assign({}, item)
					}
				})
				return data.join(''); 
			}
        },
		hash_id: function (value, encode = true) {
			var hashids = new Hashids('hashids_for_passing_url_id', 32);
			if (encode) {
				return hashids.encode(value);
			} else {
				return hashids.decode(value);
			}
		},
		dDate: function (value, format='D MMM YYYY') {
			return moment.utc(value).local().format(format)
		},
		dTime: function (value, format='LT') {
			return moment.utc(value).local().format(format)
		},
		float2: function (value = 0.00) {
			if (value) {
				let double = parseFloat(value).toFixed(2)
				//return Number(double).toLocaleString()
				return double;
			} else {
				return 0.00
			}
		},
		dDateTime: function (value, format='D MMM YYYY LT') {
			return moment.utc(value).local().format(format)
		},
		dNow: function (value) {
			// return moment(value).fromNow()
			return moment.utc(value).local().fromNow()
		},
	} //End of method
}