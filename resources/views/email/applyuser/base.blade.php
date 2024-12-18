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
                    {{-- <hr style="border-style: dashed; color: #e9ecef;"> --}}
                    <table class="row" style="width: 100%; padding: 0 10px;">
                      <tbody>
                        <tr>
                          <th class="small-6 large-6 columns first">
                            <table>
                              <tbody>
                                <tr>
                                  <th style="font-size: 13px; font-weight: 400; text-align: left;">
                                    Student Name:
                                    <strong style="color: rgba(11, 1, 70, 1);">{{ $lead->given_name }} {{ $lead->family_name }}</strong><br>
                                    <span style="color: rgba(11, 1, 70, 1);">Our Reference: {{ $apply_app->sams_ref ?? 'N/A'}}</span>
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
                                  <p class="text-left" style="font-size: 13px;color: black; font-weight: 400;">

                                    We look forward to hearing from you. <br><br>

                                    Best regards,<br>
                                    SAMS Apply Team

                                  </p>
                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>

                    <hr style="border-style: dashed; color: #e9ecef;">

                    <table class="row" style="padding: 0 10px; text-align: left;">
                      <tbody>
                        <tr>
                          <th class="small-12 large-12 columns first last">
                            <table>
                              <tr>
                                <th>
                                  <p style="font-size: 13px;color: black; font-weight: 400;">

                                    Please login to your SAMS CRM and following the below procedure to upload the requested documents or information.<br><br>

                                    <strong>
                                    To check the requirement(s):
                                    </strong>

                                  </p>

                                  <p  style="font-size: 12px;color: black; font-weight: 400; margin-left: 16px; color: #666;">
                                    &bull; Click on the notification icon at the top right of your screen. You will see a summary of all the notifications.<br>
                                    &bull; Click on the SAMS Apply reference number. This will take you to the respective student profile.<br>
                                    &bull; Click on the 'Requirements' tab. You will see a list of requirements created by the SAMS Apply Team.
                                  </p>

                                </th>
                                <th class="expander"></th>
                              </tr>
                            </table>
                          </th>
                        </tr>
                      </tbody>
                    </table>

                    {{-- <hr style="border-style: dashed; color: #e9ecef;"> --}}
                    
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
                                    <img src="{{ asset('assets/custom/img/nav_logo_applyuser.png') }}" align="center" class="float-center" onerror="this.src='{{ no_img() }}'" style="width: 110px;"> 
                                  </center>

                                  <h4 class="text-center" style="font-size: 14px; font-weight: 600; color: rgba(11, 1, 70, 1); margin-bottom: 8px;">
                                    Application Team - SAMS Apply
                                  </h4>

                                  <p class="text-center" style="font-size: 10px; font-weight: 400;">

                                    <span style="color: #9e812c;">
                                      SAMS Global Solutions Ltd.                     
                                    </span>
                                    <br>
                                    <span style="color: #9e812c;">
                                      269 Glossop Road, Sheffield S10 2HB
                                      United Kingdom. 
                                    </span>                              

                                  {{-- <hr style="border-style: dashed; color: #e9ecef;"> --}}

                                  <p class="text-center" style="margin-bottom: 10px; margin-top: 0px; line-height: 8px;">

                                    <small style="font-size: 10px !important;color: #868e96; font-weight: 400;">
                                      SAMS Apply is the trading name of SAMS Global Application Service which allows SAMS subscribers to apply to global Universities and Colleges which has official collaboration with. This e-mail and any files transmitted with it are confidential and intended solely for the use of the individual or entity to whom they are addressed. 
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