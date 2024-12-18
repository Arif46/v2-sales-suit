(function() {
  var template = Handlebars.template, templates = Handlebars.templates = Handlebars.templates || {};
templates['reminder'] = template({"1":function(container,depth0,helpers,partials,data) {
    var helper, alias1=depth0 != null ? depth0 : (container.nullContext || {}), alias2=container.hooks.helperMissing, alias3="function", alias4=container.escapeExpression, lookupProperty = container.lookupProperty || function(parent, propertyName) {
        if (Object.prototype.hasOwnProperty.call(parent, propertyName)) {
          return parent[propertyName];
        }
        return undefined
    };

  return "      <div class=\"uni_info\">\r\n        <div class=\"left\">\r\n          <img id=\"blah\" src=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"uni_flag_url") || (depth0 != null ? lookupProperty(depth0,"uni_flag_url") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"uni_flag_url","hash":{},"data":data,"loc":{"start":{"line":13,"column":30},"end":{"line":13,"column":46}}}) : helper)))
    + "\"/>\r\n        </div>\r\n        <div class=\"right\">\r\n          <dt>"
    + alias4(((helper = (helper = lookupProperty(helpers,"uni_name") || (depth0 != null ? lookupProperty(depth0,"uni_name") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"uni_name","hash":{},"data":data,"loc":{"start":{"line":16,"column":14},"end":{"line":16,"column":26}}}) : helper)))
    + "</dt>\r\n          <dd>\r\n            <span class=\"label\">\r\n              "
    + alias4(((helper = (helper = lookupProperty(helpers,"course_level") || (depth0 != null ? lookupProperty(depth0,"course_level") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"course_level","hash":{},"data":data,"loc":{"start":{"line":19,"column":14},"end":{"line":19,"column":30}}}) : helper)))
    + "\r\n            </span>\r\n          </dd>\r\n        </div>\r\n      </div>\r\n";
},"compiler":[8,">= 4.3.0"],"main":function(container,depth0,helpers,partials,data) {
    var stack1, helper, alias1=depth0 != null ? depth0 : (container.nullContext || {}), alias2=container.hooks.helperMissing, alias3="function", alias4=container.escapeExpression, lookupProperty = container.lookupProperty || function(parent, propertyName) {
        if (Object.prototype.hasOwnProperty.call(parent, propertyName)) {
          return parent[propertyName];
        }
        return undefined
    };

  return "<div class=\"reminder_popup_list_content active\">\r\n  <div class=\"header_div\">\r\n    <div class=\"icon_div\">\r\n        <i class=\"fa fa-clock-o\" aria-hidden=\"true\"></i>\r\n    </div>\r\n  </div>\r\n  <div class=\"reminder_content\">\r\n    <div class=\"content_text\">\r\n\r\n"
    + ((stack1 = lookupProperty(helpers,"if").call(alias1,(depth0 != null ? lookupProperty(depth0,"uni_id") : depth0),{"name":"if","hash":{},"fn":container.program(1, data, 0),"inverse":container.noop,"data":data,"loc":{"start":{"line":10,"column":6},"end":{"line":24,"column":13}}})) != null ? stack1 : "")
    + "\r\n      <dt>"
    + alias4(((helper = (helper = lookupProperty(helpers,"description") || (depth0 != null ? lookupProperty(depth0,"description") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"description","hash":{},"data":data,"loc":{"start":{"line":26,"column":10},"end":{"line":26,"column":25}}}) : helper)))
    + "</dt>\r\n    </div>\r\n    \r\n  </div>\r\n  \r\n  <div class=\"row creator_info_new\">\r\n    <div class=\"col-md-2 p-0 text-center\">\r\n      <img id=\"blah\" src=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"creator_image") || (depth0 != null ? lookupProperty(depth0,"creator_image") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"creator_image","hash":{},"data":data,"loc":{"start":{"line":33,"column":26},"end":{"line":33,"column":43}}}) : helper)))
    + "\"/>\r\n    </div>\r\n    <div class=\"col-md-10 p-0\">\r\n      <dt>"
    + alias4(((helper = (helper = lookupProperty(helpers,"creator_name") || (depth0 != null ? lookupProperty(depth0,"creator_name") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"creator_name","hash":{},"data":data,"loc":{"start":{"line":36,"column":10},"end":{"line":36,"column":26}}}) : helper)))
    + "</dt>\r\n      <dd>\r\n        "
    + alias4(((helper = (helper = lookupProperty(helpers,"creation_date") || (depth0 != null ? lookupProperty(depth0,"creation_date") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"creation_date","hash":{},"data":data,"loc":{"start":{"line":38,"column":8},"end":{"line":38,"column":25}}}) : helper)))
    + " <i class=\"fa fa-circle\" style=\"display: inline;font-size: 3px;color:#d4d1d1\"></i> "
    + alias4(((helper = (helper = lookupProperty(helpers,"creation_time") || (depth0 != null ? lookupProperty(depth0,"creation_time") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"creation_time","hash":{},"data":data,"loc":{"start":{"line":38,"column":108},"end":{"line":38,"column":125}}}) : helper)))
    + "\r\n      </dd>\r\n    </div>\r\n  </div>\r\n  <div class=\"reminder_footer\">\r\n    <button type=\"button\" class=\"btn btn-sm ok_btn\" data-id=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"id") || (depth0 != null ? lookupProperty(depth0,"id") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"id","hash":{},"data":data,"loc":{"start":{"line":43,"column":61},"end":{"line":43,"column":67}}}) : helper)))
    + "\">Achknowledge</button>\r\n    <button type=\"button\" class=\"btn btn-sm remind_btn mt-1\">Remind In</button>\r\n    <div class=\"remind_btns d-none\">\r\n      <button type=\"button\" class=\"btn btn-sm re_remind\" value=\"5\" data-id=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"id") || (depth0 != null ? lookupProperty(depth0,"id") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"id","hash":{},"data":data,"loc":{"start":{"line":46,"column":76},"end":{"line":46,"column":82}}}) : helper)))
    + "\">5 Mins</button>\r\n      <button type=\"button\" class=\"btn btn-sm re_remind\" value=\"15\" data-id=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"id") || (depth0 != null ? lookupProperty(depth0,"id") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"id","hash":{},"data":data,"loc":{"start":{"line":47,"column":77},"end":{"line":47,"column":83}}}) : helper)))
    + "\">15 Mins</button>\r\n      <button type=\"button\" class=\"btn btn-sm re_remind\" value=\"30\" data-id=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"id") || (depth0 != null ? lookupProperty(depth0,"id") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"id","hash":{},"data":data,"loc":{"start":{"line":48,"column":77},"end":{"line":48,"column":83}}}) : helper)))
    + "\">30 Mins</button>\r\n      <button type=\"button\" class=\"btn btn-sm re_remind\" value=\"60\" data-id=\""
    + alias4(((helper = (helper = lookupProperty(helpers,"id") || (depth0 != null ? lookupProperty(depth0,"id") : depth0)) != null ? helper : alias2),(typeof helper === alias3 ? helper.call(alias1,{"name":"id","hash":{},"data":data,"loc":{"start":{"line":49,"column":77},"end":{"line":49,"column":83}}}) : helper)))
    + "\">60 Mins</button>\r\n    </div>\r\n  </div>\r\n</div>";
},"useData":true});
})();