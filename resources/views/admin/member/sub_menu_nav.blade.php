<style type="text/css">
.navbar {
  display: flex;
  flex-direction: row;
  /*width: max-content;*/
  background-color: #fff;
  justify-content: flex-start;
  align-items: center;
  box-shadow: 0 20px 50px -25px #000;
  padding: 0;
  margin-bottom: 30px;

  top: -25px;
  margin: 0 -15px;
  padding: 0 31px;
}

.navbar > ul {
  list-style: none;
  text-align: center;
  margin: 0 10px;
  position: relative;
  border-radius: 0.25rem;
}

.navbar > ul > li {
  cursor: pointer;
    height: 35px;
    font-size: .8rem;
  /*border-radius: .25rem;*/
    display: flex;
  justify-content: center;
    align-items: center;
   /*font-weight: 500;*/
   /*padding: 0 15px;*/
   padding: 0;
   letter-spacing: .1px;
    font-family: 'Roboto', sans-serif;
}

.navbar > ul:nth-child(1) > li {
    /*width: 50px;*/
    font-size: .8rem;
  color: #666666;
}

.navbar > ul:hover > li {
  /*background-color: #dedbf1;
  border-bottom: offset 5px solid #ebebeb;*/
  /*text-shadow: 1px 1px #000;*/
  /*transition: all .2s ease-in;*/

  border-bottom: 2px solid #2e1153;
  height: 33px;
  font-weight: 500;
}

.line {
  background-color: #FF7272;
  width: 30px;
  height: 2px;
  position: absolute;
}
.navbar > ul > li a {
    color: #666666;
    opacity: .6;
}
.navbar > ul:hover > li a {
    color: #2e1153;
    opacity: 1;
}
.active_nav_bar {
    /*background-color: #dedbf1;*/
    transition: all .2s ease-in;
}
.navbar > ul:nth-child(1) {
    margin-left: 0;
    border-radius: 0.25rem;
}
.active_nav_bar li a {
	color: #2e1153 !important;
    opacity: 1 !important;
}

.navbar > .active_nav_bar > li {
    border-bottom: 2px solid #2e1153;
    font-weight: 500;
}

.sticky_submenu{
    position: fixed;
    z-index: 11;
    width: 100%;
    top: 65px;
    box-shadow: rgb(216 226 231) 0px 1px 0px 0px;
}
</style>


<div class="navbar">
    <ul class="{{ active(url('admin/crm_trial'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/crm_trial') }}">
                <i class="fa fa-user mr-2"></i>
                Trial Accounts
            </a>
        </li>
    </ul>
    <ul class="{{ active(url('admin/crm_paid'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/crm_paid') }}">
                <i class="fa fa-user mr-2"></i>
                Paid Accounts
            </a>
        </li>
    </ul>
    <ul class="{{ active(url('admin/billing_overdue'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/billing_overdue') }}">
                <i class="fa fa-user mr-2"></i>
                Billing Overdue
            </a>
        </li>
    </ul>
    <ul class="{{ active(url('admin/upcoming-renewals'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/upcoming-renewals') }}">
                <i class="fa fa-user mr-2"></i>
                Upcoming Renewals
            </a>
        </li>
    </ul>
    <ul class="{{ active(url('admin/crm_incomplete'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/crm_incomplete') }}">
                <i class="fa fa-user mr-2"></i>
                Incomplete
            </a>
        </li>
    </ul>

    <ul class="{{ active(url('admin/crm_expired'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/crm_expired') }}">
                <i class="fa fa-user mr-2"></i>
                Expired
            </a>
        </li>
    </ul> 
    
    <ul class="{{ active(url('admin/crm_all'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/crm_all') }}">
                <i class="fa fa-user mr-2"></i>
                All Subscribers
            </a>
        </li>
    </ul>
    <ul class="{{ active(url('admin/expand_all'), 'active_nav_bar') }}">
        <li>
            <a href="{{ url('admin/expand_all') }}">
                <i class="fa fa-user mr-2"></i>
                Trial Expanded History
            </a>
        </li>
    </ul>
</div>


<script type="text/javascript">
    $(document).ready(function(){
      $(window).scroll(function(){
        if($(this).scrollTop() > 1){
          $('.navbar').addClass('sticky_submenu')
        }
        else($('.navbar').removeClass("sticky_submenu"))
      });
    });
</script>