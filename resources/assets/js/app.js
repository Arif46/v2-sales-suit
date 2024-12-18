
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

require('./custom/ajax-loading.js');

import vue_mixing from './custom/vue-mixing.js';
import vSelect from 'vue-select';
import VueFlatPickr from 'vue-flatpickr-component';
import { VBTooltipPlugin } from 'bootstrap-vue';
import swal from 'bootstrap-sweetalert';

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

 Vue.mixin(vue_mixing);
 Vue.use(VueFlatPickr);
 Vue.use(VBTooltipPlugin);

// Vue.component('example-component', require('./components/ExampleComponent.vue'));
// Vue.component('quick-remarks', require('./components/QuickRemarksComponent.vue'));

Vue.component('v-select', vSelect);
Vue.component('pagination', require('laravel-vue-pagination'));

Vue.component('lead-report', require('./components/dashboard/LeadReport.vue'));
Vue.component('my-task', require('./components/dashboard/MyTask.vue'));
Vue.component('crm-summary', require('./components/dashboard/CrmSummary.vue'));
Vue.component('event', require('./components/dashboard/Event.vue'));
Vue.component('appointment', require('./components/dashboard/Appointment.vue'));
Vue.component('top-performer', require('./components/dashboard/TopPerformer.vue'));
Vue.component('initial-setup', require('./components/InitialSetupComponent.vue'));
Vue.component('vue-modal', require('./components/partials/VueModalComponent.vue'));
Vue.component('event-queries', require('./components/EventQueriesComponent.vue'));
Vue.component('event-queries-detail', require('./components/EventQueriesDetailComponent.vue'));
Vue.component('appointments', require('./components/AppointmentsComponent.vue'));
Vue.component('test', require('./components/test.vue'));

Vue.component(
	'config-market-country',
	require('./components/ConfigMarketCountryComponent.vue')
);

Vue.component('config-nationalities', require('./components/ConfigNationalitiesComponent.vue'));


const app = new Vue({
    el: '#app'
});