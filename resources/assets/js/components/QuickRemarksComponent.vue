<template>
    <h1 class="text-center" v-html='test' v-on:click="alert('Working...', 'success')"></h1>
</template>

<script>

    export default {
    	data:function(){
    		return {
    			test: 'some testing text'
    		}
    	},
    	methods:{
    		test_load:function(){
    			this.loading.open(3000);
    		}
    	},
        mounted() {
            console.log('Component mounted.')
        }
    }

</script>