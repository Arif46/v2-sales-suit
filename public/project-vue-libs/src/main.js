import Vue from './../node_modules/vue';
// import Vue from 'vue';
import vueCustomElement from 'vue-custom-element';
import VueFlatPickr from 'vue-flatpickr-component';
import helperMixin from './helper_mixin.js';
import VTooltip from 'v-tooltip';

import SamsAdminMemberProfile from '../components/SamsAdminMemberProfile.vue';

// Enable the plugin
Vue.use(vueCustomElement);
Vue.use(VueFlatPickr);
Vue.use(VTooltip);
Vue.mixin(helperMixin);

//Some text

// Register your component


Vue.customElement('sams-admin-member-profile', SamsAdminMemberProfile, {});

/* new Vue({
  el: "#app",
  render: function(h){
    return h(App);
  }
}); */