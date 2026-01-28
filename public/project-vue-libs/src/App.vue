<template>
	<!-- <sams-crm-configs api_url="http://54.219.79.250" base_url="http://iecc-new.test:8000" api_token="0uiV5tqZKMq6zMONC53eLqUZ1XChXY6aP7dgq3h1VRwWPKsvoMV3Q38BL8lB"></sams-crm-configs> -->

	<!-- <sams-crm-configs base_url="http://localhost:8000"></sams-crm-configs> -->
	<web-element base_url="http://v2-sales-suite.local/"></web-element>

</template>

<script>


//import SamsCrmInitialConfig from '../components/SamsCrmInitialConfig.vue';
// import SamsCrmConfigs from '../components/SamsCrmConfigs.vue';

// import SamsCrmFullProfile from '../components/SamsCrmFullProfile/Profile.vue';
	
import SamsCrmFullProfile from '../components/SamsAdminMemberProfile.vue';


export default {
	name: 'App',
	components:{
		'web-element': SamsCrmFullProfile
	}
}

</script>