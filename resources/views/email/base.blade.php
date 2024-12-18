<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width">
    <title>Title</title>
    
    <link rel="stylesheet" href="emails/css/foundation.css">

    <style>
      body,
      html,
      .body {
        background: #f3f3f3 !important;
      }
      
      .container.header {
        background: #f3f3f3;
      }
      
      /*.body-drip {
        border-top: 8px solid #663399;
      }*/

      /*New Style*/
      h4{
        font-size: 16px;
        font-weight: 600;
        color: rgba(11, 1, 70, 1);
      }
      hr{
        border-style: dashed;
        color: #e9ecef;
      }


      .tbl_back{
        background: #f3f3f3 !important; 
        padding: 25px 130px !important;
        font-family: 'Proxima Nova', sans-serif;
      }
      @media screen and (max-width: 596px) {
        .tbl_back{
          padding: 10px 10px !important;
        }
      }

    </style>  
  </head>
    
  <body>
    <!-- <style> -->
    <table class="body" data-made-with-foundation="">
      <tr>
        <td class="float-center" align="center" valign="top">
          <center data-parsed="">
            <table align="center" class="container body-drip float-center tbl_back">
              <tbody style="background: #fff;">
                <tr>
                  <td>
                    <table class="row" style="margin: 0 auto;">
                      <tbody>
                        <tr>
                          <th class="small-12 large-12 columns first last">
                            <table>
                              <tr>
                                <th style="margin-bottom: 0px;font-size: 16px;font-weight: 600;color: rgba(11, 1, 70, 1);text-align: center; padding-top: 7px;">
                                  <strong>{{ $info['header'] ?? 'Subject Not Specified' }}</strong>
                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>
                    <hr style="border-style: dashed; color: #e9ecef;">
                    <table class="row" style="width: 100%; padding: 0 10px;">
                      <tbody>
                        <tr>
                          <th class="small-6 large-6 columns first">
                            <table>
                              <tbody>
                                <tr>
                                  <th style="font-size: 13px; font-weight: 400;">
                                    <strong style="color: rgba(11, 1, 70, 1);">{{ $lead->given_name }} {{ $lead->family_name }}</strong><br>
                                    <span style="color: rgba(11, 1, 70, 1);">Our Reference: {{@$lead->query_number ?? 'N/A'}}</span>
                                  </th>
                                </tr>
                            </tbody></table>
                          </th>
                          <th class="small-6 large-6 columns last" style="text-align: -webkit-right;">
                            <table>
                              <tbody><tr>
                                <th class="text-right" style="text-align: right; font-weight: 400;">
                                  <span style="color: rgba(11, 1, 70, 1); font-size: 13px;">{{ now()->format('d M Y') }}</span>
                                </th>
                              </tr>
                            </tbody></table>
                          </th>
                        </tr>
                      </tbody>
                    </table>
                    <table class="row" style="width: 100%; text-align: left; color: black; padding: 0 10px;">
                      <tbody>
                        <tr>
                          <th class="small-12 large-12 columns first last">
                            <table style="width: 100%;">
                              <tr>
                                <th style="font-weight: 400;">
                                  @yield('main')
                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>
                    <table class="row" style="padding: 0 10px; text-align: left;">
                      <tbody>
                        <tr>
                          <th class="small-12 large-12 columns first last">
                            <table>
                              <tr>
                                <th>
                                  <p class="text-left" style="font-size: 13px;color: black; font-weight: 400;">Please mention your Ref. <strong>{{ $lead->query_number }}</strong> in case you need to contact us to process your query more quickly. You are welcome to call us <strong>{{ $contact }}</strong> to discuss any issue regarding your application.</p>
                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>
                    <hr style="border-style: dashed; color: #e9ecef;">
                    <table class="row collapsed footer" style="width: 100%;">
                      <tbody>
                        <tr>
                          <th class="small-12 large-12 columns first last">
                            <table style="width: 100%;">
                              <tr>
                                <th>
                                  <table class="spacer">
                                    <tbody>
                                      <tr>
                                        <td height="16px" style="font-size:16px;line-height:16px;">&#xA0;</td>
                                      </tr>
                                    </tbody>
                                  </table>
                                  <center data-parsed=""> 
                                    <img src="{{ media_url(cn($lead, 'company.logo_media_id', 0)) }}" alt="{{ cn($lead, 'company.name', 'Company Not Found') }}" align="center" class="float-center" onerror="this.src='{{ no_img() }}'" style="width: 110px; margin-bottom: 15px;"> 
                                  </center>
                                  <h4 class="text-center" style="font-size: 14px; font-weight: 600; color: rgba(11, 1, 70, 1);">{{ cn($lead, 'company.name', 'Company Not Found') }}</h4>
                                  <p class="text-center" style="font-size: 10px; font-weight: 400;">
                                    <span style="color: #9e812c;">
                                      {{ cn($lead, 'office.address') }}
                                    </span><br>
                                    @if(isset($info['office_contacts']['phone']))
                                    <span style="color: #9e812c;">
                                        Telephone:
                                        @if(isset($info['office_contacts']['phone_code']))
                                        {{ $info['office_contacts']['phone_code'] }} - {{ $info['office_contacts']['phone'] }}
                                        @else
                                        {{ $info['office_contacts']['phone'] }}
                                        @endif
                                    </span>,
                                    @endif

                                    @if(isset($info['office_contacts']['mobile']))
                                    <span style="color: #9e812c;">
                                        Mobile: 
                                        @if(isset($info['office_contacts']['mob_code']))
                                        {{ $info['office_contacts']['mob_code'] }} - {{ $info['office_contacts']['mobile'] }}
                                        @else
                                        {{ $info['office_contacts']['mobile'] }}
                                        @endif
                                    </span>
                                    @endif
                                    <br>
                                    @if(isset($info['office_contacts']['whatsapp']))
                                        <span style="color: #9e812c;">
                                          Whataapp: {{ $info['office_contacts']['whatsapp'] }}
                                        </span>
                                    @endif

                                    @if(isset($info['office_contacts']['viber']))
                                        <span style="color: #9e812c;">
                                          Viber: {{ $info['office_contacts']['viber'] }}
                                        </span>
                                    @endif
                                    <br>
                                    <span style="color: #9e812c;">Email: {{ cn($lead, 'office.email') }}</span>
                                    @if(isset($info['office_contacts']['website']))
                                        <span style="color: #9e812c;">Website: {{ $info['office_contacts']['website'] }}</span>
                                    @endif
                                  </p>
                                  @if(isset($info['office_contacts']) && $info['office_contacts'])
                                  <center data-parsed="">
                                    <table align="center" class="menu float-center">
                                      <tr>
                                        <td>
                                          <table>
                                            <tr>
                                              @if(isset($info['office_contacts']['facebook']))
                                              <th class="menu-item float-center" style="padding-right: 10px;">
                                                <a href="{{ $info['office_contacts']['facebook'] }}"><img src="{{ asset('assets/img/email_social_icon/facebook_black1.png') }}" style="width: 22px;"></a>
                                              </th>
                                              @endif
                                              @if(isset($info['office_contacts']['twitter']))
                                              <th class="menu-item float-center" style="padding-right: 10px;">
                                                <a href="{{ $info['office_contacts']['twitter'] }}"><img src="{{ asset('assets/img/email_social_icon/twitter_black1.png') }}" style="width: 22px;"></a>
                                              </th>
                                              @endif
                                              @if(isset($info['office_contacts']['instagram']))
                                              <th class="menu-item float-center">
                                                <a href="{{ $info['office_contacts']['instagram'] }}"><img src="{{ asset('assets/img/email_social_icon/instagram_black1.png') }}" alt="" style="width: 22px;"></a>
                                              </th>
                                              @endif
                                            </tr>
                                          </table>
                                        </td>
                                      </tr>
                                    </table>
                                  </center>
                                  @endif
                                  <hr style="border-style: dashed; color: #e9ecef;">
                                  <p class="text-center"><small style="color: #484856; font-weight: bold;font-size: 15px !important;"><span>&copy; SAMS Global {{ now()->format('Y') }}</span></small><br> </p>
                                  <p class="text-center">
                                    <small style="font-size: 10px !important;color: #868e96; font-weight: 400;">
                                    This notification has been issued by SAMS Global for the above named clients on behalf of
                                    @if(isset($agent))
                                    {{ cn($agent, 'company.name') }}
                                    @else(isset($lead))
                                    {{ cn($lead, 'company.name')  }}
                                    @endif
                                    </small>
                                  </p>
                                  
                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
              </tbody>
            </table>
          </center>
        </td>
      </tr>
    </table>
  </body>

</html>