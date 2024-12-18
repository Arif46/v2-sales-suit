<style type="text/css">
.navbar_invoice_report {
  display: flex;
  flex-direction: row;
  background-color: #f5f4fd;
  justify-content: flex-start;
  align-items: center;
  padding: 0;
  margin-bottom: 30px;
  top: -26px;
  margin: 0 -15px;
  padding: 10px 27px;
  position: relative;
  border-bottom: 2px solid #e8edef;
  border-top: 2px solid #e8edef;
}

.navbar_invoice_report > ul {
  list-style: none;
  text-align: center;
  margin: 0;
  position: relative;
  border-radius: 0.25rem;
}

.navbar_invoice_report > ul > li {
    cursor: pointer;
    justify-content: center;
    align-items: center;
    font-family: 'Roboto', sans-serif;
    background: #fff;
    padding: 5px 10px;
    line-height: 1.4;
    border: solid 1px #d8e2e7;
    border-radius: 0.25rem;
    width: max-content;
    letter-spacing: 0.2px;
    margin: 0 10px 0 0;
    display: inline-block;
    font-size: 12px;
}

.navbar_invoice_report > ul:nth-child(1) > li {
    font-size: .8rem;
    color: #666666;
}

.navbar_invoice_report > ul:hover > li {
  font-weight: 500;
}

.line {
  background-color: #FF7272;
  width: 30px;
  height: 2px;
  position: absolute;
}
.navbar_invoice_report > ul > li a {
    color: #666666;
    opacity: .6;
}
.navbar_invoice_report > ul:hover > li a {
    color: #2e1153;
    opacity: 1;
}
.active_nav_bar {
    transition: all .2s ease-in;
}
.navbar_invoice_report > ul:nth-child(1) {
    margin-left: 0;
    border-radius: 0.25rem;
}
.active_nav_bar li a {
	color: #2e1153 !important;
    opacity: 1 !important;
}

.navbar_invoice_report > .active_nav_bar > li {
    font-weight: 500;
}

.sticky_submenu_invoice_report{
    position: fixed;
    z-index: 11;
    width: 100%;
    top: 101px;
    box-shadow: rgb(216 226 231) 0px 1px 0px 0px;

    /*inline-size: auto;*/
}


.content_header {
    display: flex;
    width: 100%;
    line-height: 1.2;
}
.content_header .left {
    width: 40px;
    align-self: center;
}
.content_header .right {
    width: calc(100% - 40px);
    align-self: center;
}
.content_header .left .fa {
    padding: 7px 6px;
    background: #f1f0fb;
    border-color: transparent;
    color: #2e1153;
    border-radius: 100%;
    font-size: 14px;
    border: 1px solid #ceccda;
}
.content_header .right .main_title {
    font-size: 18px;
    font-weight: 600;
    display: block;
}
.pagination li {
    min-width: 20px;
    min-height: 20px;
    padding: 3px 10px;
    text-align: center;
    font-size: 14px;
    margin: 0 4px;
    background: #dedbf1;
}
.pagination li.active{
    background: #2e1153;
    color: #fff;
}
.pagination li:first-child, .pagination li:last-child{
    background: #f5f4fd;
}
.pagination{
    display: inline-flex;
    margin: 20px 0 10px;
}
.pagination li:first-child{
    margin-left: 0;
}
.pagination li:last-child{
    margin-right: 0;
}
.list_table thead tr th:nth-child(n+3){
    width:10%;
}
.list_table thead tr th:nth-child(1){
    width: 5%;
}
</style>

<div class="navbar_invoice_report">
    
    <ul class="{{ active(route('admin.invoice.invoice-report', 'final-report'), 'active_nav_bar') }}">
        <li>
            <a href="{{ route('admin.invoice.invoice-report', 'final-report') }}">
                Final Report
            </a>
        </li>
    </ul>
    <ul class="{{ active(route('admin.invoice.invoice-report', 'yearly-subscriber-details'), 'active_nav_bar') }}">
        <li>
            <a href="{{ route('admin.invoice.invoice-report', 'yearly-subscriber-details') }}">
                Yearly Subscriber Details
            </a>
        </li>
    </ul>
    <ul class="{{ active(route('admin.invoice.invoice-report', 'package-wise-breakdown'), 'active_nav_bar') }}">
        <li>
            <a href="{{ route('admin.invoice.invoice-report', 'package-wise-breakdown') }}">
                Package Wise Breakdown
            </a>
        </li>
    </ul>
    <ul class="{{ active(route('admin.invoice.invoice-report', 'summary'), 'active_nav_bar') }}">
        <li>
            <a href="{{ route('admin.invoice.invoice-report', 'summary') }}">
                Summary
            </a>
        </li>
    </ul>

</div>



<script type="text/javascript">
    $(document).ready(function(){
      $(window).scroll(function(){
        if($(this).scrollTop() > 1){
          $('.navbar_invoice_report').addClass('sticky_submenu_invoice_report')
        }
        else($('.navbar_invoice_report').removeClass("sticky_submenu_invoice_report"))
      });
    });
</script>