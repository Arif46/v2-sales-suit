<template>
  <div class="mt-3" v-if="data">
    <button class="btn btn-sm btn-info" v-on:click="paginate('first')">
      <i class="fa fa-step-backward" aria-hidden="true"></i>
    </button>
    <button class="btn btn-sm btn-info" v-on:click="paginate('previous')" v-bind:disabled="cn(data, 'prev_page_url', false)==false">
      <i class="fa fa-play fa-flip-horizontal" aria-hidden="true"></i>
    </button>
    <button class="btn btn-sm btn-info" v-on:click="paginate('next')" v-bind:disabled="cn(data, 'next_page_url', false)==false">
      <i class="fa fa-play" aria-hidden="true"></i>
    </button>
    <button class="btn btn-sm btn-info" v-on:click="paginate('last')">
      <i class="fa fa-step-forward" aria-hidden="true"></i>
    </button>
    <small>
      Showing from
      <span v-html="data.from"></span>
      to
      <span v-html="data.to"></span>
      of
      <span v-html="data.total"></span>
      items
    </small>
  </div>
</template>

<script>
    export default {
    	props:['data']
    }
</script>
