<?php
require_once("config.php");
require_once("class.login.php");


//if ($_SERVER["HTTP_X_FORWARDED_FOR"] != "") {
//    $IP = $_SERVER["HTTP_X_FORWARDED_FOR"];
//    $proxy = $_SERVER["REMOTE_ADDR"];
//    $host = @gethostbyaddr($_SERVER["HTTP_X_FORWARDED_FOR"]);
//} else {
//    $IP = $_SERVER["REMOTE_ADDR"]; 
//    $proxy = "No proxy detected";
//    $host = @gethostbyaddr($_SERVER["REMOTE_ADDR"]);
//}
//
//if (strpos($IP, '192.168.195') !== false) {
//    header("Location: http://192.168.195.6/home/login.php");
//}
//
//if (strpos($IP, '192.168.194') !== false) {
//    header("Location: http://192.168.195.6/home/login.php");
//}

$log = new logmein();
if ($log->logincheck($_SESSION['loggedin']) == false) {
    header("Location: http://$webhost/login.php");
} else {
    $loggedin = $_SESSION['loggedin'];
    $user_number = $_SESSION['Number'];
    $user_cluster = $_SESSION['Cluster'];
    $user_designationname = $_SESSION['DesignationName'];
    $user_department = $_SESSION['Department'];
    $user_line = $_SESSION['Line'];
    $user_section = $_SESSION['section'];
    $user_d_i = $_SESSION['d_i'];
    $user_company = $_SESSION['Company'];
    $user_grade = $_SESSION['grade'];
    $user_location = $_SESSION['Location'];
    $user_dateOfapp = $_SESSION['DateOfApp'];
    $user_dateresigned = $_SESSION['DateResigned'];
    $user_tc_no = $_SESSION['tc_no'];
    $user_gender = $_SESSION['Gender'];
    $user_name = $_SESSION['Name'];
    $user_mobileno = $_SESSION['MobileNo'];
    $user_knownname = $_SESSION['KnownName'];
    $user_emailaddress = $_SESSION['EmailAddress'];


    if (isset($_GET['page'])) {
        $page = $_GET['page'];
    } else {
        $page = "dashboard";
    }
}
?><!DOCTYPE html> 
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
    <head>
        
        
        
       
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>GRIEVANCE</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.5 -->
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="pg/bower_components/font-awesome/css/font-awesome.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="pg/bower_components/ionicons/css/ionicons.min.css">
        <!-- Date Picker -->
        <link rel="stylesheet" href="plugins/datepicker/datepicker3.css">
        <!-- daterange picker -->
        <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker-bs3.css">
        <!-- iCheck for checkboxes and radio inputs -->
        <link rel="stylesheet" href="plugins/iCheck/all.css">
        <!-- Bootstrap Color Picker -->
        <link rel="stylesheet" href="plugins/colorpicker/bootstrap-colorpicker.min.css">
        <!-- Bootstrap time Picker -->
        <link rel="stylesheet" href="plugins/timepicker/bootstrap-timepicker.min.css">
        <!-- Select2 -->
        <link rel="stylesheet" href="plugins/select2/select2.min.css">

        <!-- DataTables -->
        <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">

        <!-- Theme style -->
        <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
        <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
              page. However, you can choose any other skin. Make sure you
              apply the skin class to the body tag so the changes take effect.
        -->
        <link rel="stylesheet" href="dist/css/skins/skin-blue.min.css">

        <link href="plugins/notification/Lobibox.min.css" rel="stylesheet" type="text/css"/>



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
         <!-- jQuery 2.1.4 -->
            <script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>
            <!-- Bootstrap 3.3.5 -->
            <script src="bootstrap/js/bootstrap.min.js"></script>
            <!-- Select2 -->
            <script src="plugins/select2/select2.full.min.js"></script>
            <!-- InputMask -->
            <script src="plugins/input-mask/jquery.inputmask.js"></script>
            <script src="plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
            <script src="plugins/input-mask/jquery.inputmask.extensions.js"></script>
            <!-- date-range-picker -->
            <script src="pg/bower_components/moment/min/moment.min.js"></script>
            <script src="plugins/daterangepicker/daterangepicker.js"></script>
            <!-- datepicker -->
            <script src="plugins/datepicker/bootstrap-datepicker.js"></script>
            <!-- bootstrap color picker -->
            <script src="plugins/colorpicker/bootstrap-colorpicker.min.js"></script>
            <!-- bootstrap time picker -->
            <script src="plugins/timepicker/bootstrap-timepicker.min.js"></script>
            <!-- SlimScroll 1.3.0 -->
            <script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
            <!-- iCheck 1.0.1 -->
            <script src="plugins/iCheck/icheck.min.js"></script>
            
            
            <script src="dist/jquery.blockUI.js" type="text/javascript"></script>
            
            
            
            <!-- FastClick -->
            <script src="plugins/fastclick/fastclick.js"></script>
            <!-- DataTables -->
            <script src="plugins/datatables/jquery.dataTables.min.js"></script>
            <script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
            <!-- AdminLTE App -->

            <script src="dist/js/app.min.js"></script>
            <script src="plugins/notification/lobibox.min.js" type="text/javascript"></script>
            <script src="plugins/hc/hs.js" type="text/javascript"></script>
            <script src="plugins/edit/jquery.jeditable.mini.js" type="text/javascript"></script>
            <script src="dist/print.js" type="text/javascript"></script>



            <!-- keyboard widget css & script (required) -->
<!--            <link href="plugins/keyboard_master/css/keyboard.css" rel="stylesheet">
            <script src="plugins/keyboard_master/js/jquery.keyboard.js"></script>
            <script src="plugins/keyboard_master/js/jquery.mousewheel.js"></script>
            <script src="plugins/keyboard_master/js/jquery.keyboard.extension-typing.js"></script>
            <script src="plugins/keyboard_master/js/jquery.keyboard.extension-autocomplete.js"></script>
            <script src="plugins/keyboard_master/js/jquery.keyboard.extension-caret.js"></script>-->

<!-- <script type="text/javascript">

                    $(function () {
        get_factory();
        $(".select2").select2();
    });
getall();

var user_id='-1';

                function chat_line(from_per)
                {
                user_id=from_per;
                    var sssc = 'http://192.168.150.80/efficiency/controllers/image.php?employee='+from_per;
                  
                     document.getElementById('chat_img').src = sssc;
                    
                    //alert(from_per);
               //     alert(from_per);
              
                        
$('#crone').empty();
$('#crone').html('<div></div>');
   
            $.getJSON("controllers/getDBUp_wall.php",
        {
            method:"chat_line",
            from_per:from_per
        },
     function(a){
            var ul=document.getElementById('crone'); 
            for(var b in a)
            {
            var li = document.createElement('li'); 
            var me_u= (a[b]['me_u']);
           var k_name= (a[b]['k_name']);
           var time_deff= (a[b]['time_deff']);
           var massage= (a[b]['massage']);
           var from_per2= (a[b]['from_per']);
           
           
             //var str = 'chat_line('+from_per+')';
             //var str='chat_line("'+from_per+'")';
            
                li.innerHTML="<span class='chat-img pull-"+me_u+"'><img src='http://192.168.150.80/efficiency/controllers/image.php?employee="+from_per2+"' alt='User Avatar' class='img-circle' /></span><div class='chat-body clearfix'><div class='header'><strong class='primary-font'>"+k_name+"</strong> <small class='pull-right text-muted'><span class='glyphicon glyphicon-time'></span>"+time_deff+"</small></div><p>"+massage+"</p></div>";
                ul.appendChild(li);
            }      
        });   
                    
                }
                
                function getall()
                {
                 
                    $.getJSON("controllers/getDBUp_wall.php",
                    {
                        method:"massage_list_count",
                    },

                    function(a){

                        document.getElementById("emps").innerHTML = a[0]['no_of_sms'];
                        document.getElementById("nosm").innerHTML = 'You have ' + a[0]['no_of_sms'] +' Unread messages';
                        
                           //alert(a[0]['no_of_sms']);

                    });
                }
                massage_list();
                
                function massage_list(){
    

    
$('#buhaha').empty();
$('#buhaha').html('<div></div>');
   
            $.getJSON("controllers/getDBUp_wall.php",
        {
            method:"massage_list"
        },
     function(a){
            var ul=document.getElementById('buhaha'); 
            for(var b in a)
            {
            var li = document.createElement('a'); 
            var ind_msgs= (a[b]['ind_msgs']);
           var from_per= (a[b]['from_per']);
           var k_name= (a[b]['k_name']);
           var time_deff= (a[b]['time_deff']);
           var massage= (a[b]['massage']);
           
           
             //var str = 'chat_line('+from_per+')';
             var str='chat_line("'+from_per+'")';
            
                li.innerHTML="<div class='pull-left' onclick='"+str+"'> (" + ind_msgs +") <img src='http://192.168.150.80/efficiency/controllers/image.php?employee=" + from_per + "' class='img-circle' alt='User Image'></div><h4>"+ k_name +"<small><i class='fa fa-clock-o'></i> "+time_deff+"</small></h4><p>"+massage+"</p>";
                ul.appendChild(li);
            }      
        });     
  } 
                
                
                
                

    
    
    function get_system_users()
    {
   
        $.getJSON("controllers/getDBUp_wall.php",
        {
            method:"get_system_users"
        },
           
        function(a){
            $("#ponum >option").remove();
            $("#ponum").append(new Option("Select Style Name...","-1"));
            for(var b in a)
            {
                $("#ponum").append(new Option(a[b]['val'],a[b]['Number']));
            }   
            $("#ponum").trigger("change");   
        });   
    }
                
                function pop_mesg()
                {
                    get_system_users();
                    $('#mesg').click();
                    
                }
                
                
                
               
                 function send_new_massage()
        {
            var ponum = $('#ponum').val();
            var msgbody = $('#msgbody').val();
           //  alert(msgbody);
            
            if(ponum =='-1' || msgbody == '')
            {
                note('Please Check The Details..!!!','warning');
            }
            else
            {    
                $.getJSON("controllers/getDBUp_wall.php",
                {
                    method:"send_new_massage",
                    ponum:ponum,
                    msgbody:msgbody
                },
            function(a){
                    note('Your Message Sent Successfully..!!!','success');
                    $('#msgbody').val('');
                    chat_line(ponum);
                    get_system_users();
                    getall();
                     massage_list();
                    
                   // get_factory();
                    });
            
            }    
        }
        
        
                         function send_chat()
        {
            
            var msgbody = $('#btn-input').val();
   
           
            if(user_id =='-1' || msgbody == '')
            {
                note('Please Check The Details..!!!','warning');
            }
            else
            {    
                $.getJSON("controllers/getDBUp_wall.php",
                {
                    method:"send_new_massage2",
                    ponum:user_id,
                    msgbody:msgbody
                },
            function(a){
                    note('Your Message Sent Successfully..!!!','success');
                    $('#btn-input').val('');
                    chat_line(user_id);
                   // get_system_users();
                    getall();
                     massage_list();
                   // get_factory();
                    });
            
            }    
        }
        
        
        function doSomething() {
  chat_line(user_id);
       getall();
        massage_list();
}

setInterval(doSomething, 15000);
        
        
        
 
                
                
                </script>-->

        
                    
    </head>
    <!--
    BODY TAG OPTIONS:
    =================
    Apply one or more of the following classes to get the
    desired effect
    |---------------------------------------------------------|
    | SKINS         | skin-blue                               |
    |               | skin-black                              |
    |               | skin-purple                             |
    |               | skin-yellow                             |
    |               | skin-red                                |
    |               | skin-green                              |
    |---------------------------------------------------------|
    |LAYOUT OPTIONS | fixed                                   |
    |               | layout-boxed                            |
    |               | layout-top-nav                          |
    |               | sidebar-collapse                        |
    |               | sidebar-mini                            |
    |---------------------------------------------------------|
    -->
    <body class="hold-transition skin-blue sidebar-mini">
        
        
        <div class="wrapper">
            
            
<!--            <div id="message_pop" class="modal modal-primary" role="dialog">
            <div style="top: 200px;" class="modal-dialog">
             Modal content
                <div class="modal-content">
            <div class="modal-header">
                <button id="close_pop_quan" type="button" class="close" data-dismiss="modal"><i class="fa fa-close"></i></button>
                <h4 class="modal-title">Select Details and Send</h4>
            </div>
        <div class="modal-body">
        <div class="box">
            
             /.box-header 
            <div class="box-body">
            
            <div class="col-md-12">                
              <div class="box-header">
                <h3 class="box-title">To Person :</h3>
              </div>
              <div class="form-group">
                        <div class="input-group">
                             <div class="input-group-addon">
                                <i class="fa fa-user"></i>
                            </div>
                            <select id="ponum" onchange="" name="ponum" class="form-control select2" style="width: 100%;">
                                <option value="-1">Please select a Person</option>
                            </select>
                            
                        </div>
                 /.input group 
              </div>
            </div> 
                
               <div class="col-md-12">                
              <div class="box-header">
                <h3 class="box-title">Message Body</h3>
              </div>
              <div class="form-group">
                        <div class="input-group">
                             
                            <div class="input-group-addon">
                               <i class="fa fa-pencil-square"></i>
                            </div>
                            <textarea id="msgbody" name="msgbody" class="form-control" rows="4" placeholder="Enter Your Message..."></textarea>
               
                        </div>
                 /.input group 
              </div>
            </div>   
                
                
            </div>
             /.box-body 
            <div class="modal-footer">
                <button id="send_msg" onclick="send_new_massage()" type="button" class="btn btn-primary btn-lg" style="width: 100px">Send</button>
            </div>
        </div>
     </div>
    </div>-->
            
            <button type="button" id="mesg" style="display: none" data-toggle="modal" data-target="#message_pop"></button>
            
            <!-- Main Header -->
            <header class="main-header"> 

                <!-- Logo -->
                <a href="index.php" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini"><b>GRIEVANCE</b></span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg"><b>GRIEVANCE</b></span>
                </a>

                <!-- Header Navbar -->
                <nav class="navbar navbar-static-top" role="navigation">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <!-- Navbar Right Menu -->
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">

                            <!-- User Account Menu -->
                            <li class="dropdown user user-menu">
                                <!-- Menu Toggle Button -->
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <!-- The user image in the navbar-->
<!--                                    <img src="http://192.168.150.80/efficiency/controllers/image.php?employee=<?php echo $user_number ?>" class="user-image" alt="User Image">-->
                                    <i class="fa fa-chrome"></i>
                                    <!-- hidden-xs hides the username on small devices so only the image appears. -->
                                    <span class="hidden-xs"><?php echo $user_knownname ?></span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- The user image in the menu -->
                                    <li class="user-header">
<!--                                        <img src="http://192.168.150.80/efficiency/controllers/image.php?employee=<?php echo $user_number ?>" class="img-circle" alt="User Image">-->
                                        <i class="fa fa-chrome"></i>

                                        <p>
                                            <?php echo $user_knownname ?> - <?php echo $user_designationname ?>
                                            <small>Member since <?php echo $user_dateOfapp ?></small>
                                        </p>
                                    </li>
                                    <!-- Menu Body -->
<!--                                    <li class="user-body">
                                        <div class="row">
                                            <div class="col-xs-4 text-center">
                                                <a href="#">Followers</a>
                                            </div>
                                            <div class="col-xs-4 text-center">
                                                <a href="#">Sales</a>
                                            </div>
                                            <div class="col-xs-4 text-center">
                                                <a href="#">Friends</a>
                                            </div>
                                        </div>
                                         /.row 
                                    </li>-->
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <a href="http://192.168.150.80/pms_pt/index.php?page=User%20Profile&tableID=" class="btn btn-default btn-flat">Reset</a>
                                        </div>
                                        <div class="pull-right">
                                            <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                                        </div>
                                    </li>
                                </ul>
                            </li>

                        </ul>

                    </div>


                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <!-- Messages: style can be found in dropdown.less-->

         
<!--                  $arraypw = $dataAccess->massage_list_count();-->
 
<!-- 
                            <li class="dropdown messages-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-envelope"></i>
                                    <span class="label label-success" id="emps"></span>
                                </a>
                                
                                
                                <ul class="dropdown-menu">
                                    <li class="header" id="nosm"></li>
                                    <li>
                                      
                                        <ul class="menu">
 
 

                             end message 

                            $arraypw = $dataAccess->massage_list();
 
 <li id="buhaha">
                    
                  </li>
 
 
                        </ul>
                        </li>
                        <li class="footer"><a href="#">See All Messages</a></li>
                        </ul>
                        </li>-->


                        <!-- Control Sidebar Toggle Button -->
                        
                        
<!--                        <li>
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" onclick="pop_mesg()">
                                    <i class="fa fa-send-o"></i>
                                    <span class="label label-success" id=""></span>
                                </a>
                        </li>-->
                        </ul>
                        


                    </div>
<!--                    <div class="container">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="panel panel-primary">
                                    <div class="panel-heading" id="accordion">
                                        <span class="glyphicon glyphicon-comment"></span>
                                         <img id="chat_img" src="" style="width: 28px; height: 28px;" alt="" class="img-circle" />
                                       
                                        Chat Line
                                        <div class="btn-group pull-right">
                                            <a type="button" class="btn btn-default btn-xs" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                                <span class="glyphicon glyphicon-chevron-down"></span>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="panel-collapse collapse" id="collapseOne">
                                        <div class="panel-body">
                                            <ul class="chat">
 
 

                            $arraypw2 = $dataAccess->chat_line($id);
 
 
       <li class="left clearfix" id="crone">
           
                        </li>
 
                        </ul>
                    </div>
                    <div class="panel-footer">
                        <div class="input-group">
                            <input id="btn-input" type="text" class="form-control input-sm" placeholder="Type your message here..." />
                            <span class="input-group-btn">
                                <button class="btn btn-warning btn-sm" onclick="send_chat()" id="btn-chat">Send</button>
                            </span>
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>-->

                </nav>


                <style>
                    .chat
                    {
                        list-style: none;
                        margin: 0;
                        padding: 0;
                    }

                    .chat li
                    {
                        margin-bottom: 10px;
                        padding-bottom: 2px;
                        border-bottom: 1px dotted #B3A9A9;
                    }

                    .chat li.left .chat-body
                    {
                        margin-left: 60px;
                    }

                    .chat li.right .chat-body
                    {
                        margin-right: 60px;
                    }


                    .chat li .chat-body p
                    {
                        margin: 0;
                        color: #777777;
                    }

                    .panel .slidedown .glyphicon, .chat .glyphicon
                    {
                        margin-right: 5px;
                    }

                    .panel-body
                    {
                        overflow-y: scroll;
                        height: 250px;
                    }

                    ::-webkit-scrollbar-track
                    {
                        -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
                        background-color: #F5F5F5;
                    }

                    ::-webkit-scrollbar
                    {
                        width: 12px;
                        background-color: #F5F5F5;
                    }

                    ::-webkit-scrollbar-thumb
                    {
                        -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,.3);
                        background-color: #555;
                    }

                </style>



            </header>
            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">

                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">

                    <!-- Sidebar user panel (optional) -->
                    <div class="user-panel">
                        <div class="pull-left image">
<!--                            <img src="http://192.168.150.80/efficiency/controllers/image.php?employee=<?php echo $user_number ?>" class="img-circle" alt="User Image">-->
                            <i class="fa fa-chrome"></i>
                        </div>
                        <div class="pull-left info">
                            <p><?php echo "Hi $user_knownname" ?></p>
                            <!-- Status -->
                            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                        </div>
                    </div>

                    <!-- search form (Optional) -->
<!--                    <form action="#" method="get" class="sidebar-form">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search...">
                            <span class="input-group-btn">
                                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                    </form>-->
                    <!-- /.search form -->





                    <!-- Sidebar Menu -->
                    <?php
                    include 'sidebar_menu.php';
                    ?>
                    <!-- /.sidebar-menu -->
                </section>
                <!-- /.sidebar -->
            </aside>
            <!-- REQUIRED JS SCRIPTS -->
           
            <script type="text/javascript">

 

                $.fn.dataTableExt.oApi.fnReloadAjax = function (oSettings, sNewSource, fnCallback, bStandingRedraw)
                {
                    if (sNewSource !== undefined && sNewSource !== null) {
                        oSettings.sAjaxSource = sNewSource;
                    }

                    // Server-side processing should just call fnDraw
                    if (oSettings.oFeatures.bServerSide) {
                        this.fnDraw();
                        return;
                    }

                    this.oApi._fnProcessingDisplay(oSettings, true);
                    var that = this;
                    var iStart = oSettings._iDisplayStart;
                    var aData = [];

                    this.oApi._fnServerParams(oSettings, aData);

                    oSettings.fnServerData.call(oSettings.oInstance, oSettings.sAjaxSource, aData, function (json) {
                        /* Clear the old information from the table */
                        that.oApi._fnClearTable(oSettings);

                        /* Got the data - add it to the table */
                        var aData = (oSettings.sAjaxDataProp !== "") ?
                                that.oApi._fnGetObjectDataFn(oSettings.sAjaxDataProp)(json) : json;

                        for (var i = 0; i < aData.length; i++)
                        {
                            that.oApi._fnAddData(oSettings, aData[i]);
                        }

                        oSettings.aiDisplay = oSettings.aiDisplayMaster.slice();

                        that.fnDraw();

                        if (bStandingRedraw === true)
                        {
                            oSettings._iDisplayStart = iStart;
                            that.oApi._fnCalculateEnd(oSettings);
                            that.fnDraw(false);
                        }

                        that.oApi._fnProcessingDisplay(oSettings, false);

                        /* Callback user function - for event handlers etc */
                        if (typeof fnCallback == 'function' && fnCallback !== null)
                        {
                            fnCallback(oSettings);
                        }
                    }, oSettings);
                };


                function note(msg, head)
                {
                    Lobibox.notify(head, {
                        msg: msg
                    });

                }







                function keyboard_num(id) {
                    $(function () {

                        // text that is typed when when pressing the
                        // keyboard icon (actual code using .typeIn()
                        // is at the bottom of this code block
                        var simulateTyping = "Hello World!!1\b <3";

                        // create a new language (love, awww) by copying the english language
                        // file. we're doing this just for this demo, so we can add "<3" to the
                        // combo regex
                        $.keyboard.language.love = $.extend($.keyboard.language.en);

                        $('#' + id).keyboard({
                            // set this to ISO 639-1 language code to override language set by
                            // the layout: http://en.wikipedia.org/wiki/List_of_ISO_639-1_codes
                            // language defaults to ["en"] if not found
                            language: ['love'],
                            rtl: false,
                            // *** choose layout & positioning ***
                            // choose from 'qwerty', 'alpha',
                            // 'international', 'dvorak', 'num' or
                            // 'custom' (to use the customLayout below)
                            layout: 'num',
                            customLayout: {
                                'default': [
                                    'd e f a u l t',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta1': [
                                    'm y m e t a 1',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta2': [
                                    'M Y M E T A 2',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ]
                            },
                            // Used by jQuery UI position utility
                            position: {
                                // null = attach to input/textarea;
                                // use $(sel) to attach elsewhere
                                of: null,
                                my: 'center bottom',
                                at: 'center bottom',
                                // used when "usePreview" is false
                                at2: 'center bottom'
                            },
                            // allow jQuery position utility to reposition the keyboard on
                            // window resize
                            reposition: true,
                            // true: preview added above keyboard;
                            // false: original input/textarea used
                            usePreview: true,
                            // if true, the keyboard will always be visible
                            alwaysOpen: false,
                            // give the preview initial focus when the keyboard
                            // becomes visible
                            initialFocus: true,
                            // Avoid focusing the input the keyboard is attached to
                            noFocus: false,
                            // if true, keyboard will remain open even if
                            // the input loses focus.
                            stayOpen: false,
                            // if true, keyboard will not close if you press escape.
                            ignoreEsc: false,
                            // *** change keyboard language & look ***
                            display: {
                                'meta1': '\u2666', // Diamond
                                'meta2': '\u2665', // Heart

                                // check mark (accept)
                                'a': '\u2714:Accept (Shift-Enter)',
                                'accept': 'Accept:Accept (Shift-Enter)',
                                'alt': 'AltGr:Alternate Graphemes',
                                // Left arrow (same as &larr;)
                                'b': '\u2190:Backspace',
                                'bksp': 'Bksp:Backspace',
                                // big X, close/cancel
                                'c': '\u2716:Cancel (Esc)',
                                'cancel': 'Cancel:Cancel (Esc)',
                                // clear num pad
                                'clear': 'C:Clear',
                                'combo': '\u00f6:Toggle Combo Keys',
                                // num pad decimal '.' (US) & ',' (EU)
                                'dec': '.:Decimal',
                                // down, then left arrow - enter symbol
                                'e': '\u21b5:Enter',
                                'empty': '\u00a0', // &nbsp;
                                'enter': 'Enter:Enter',
                                // left arrow (move caret)
                                'left': '\u2190',
                                // caps lock
                                'lock': '\u21ea Lock:Caps Lock',
                                'next': 'Next \u21e8',
                                'prev': '\u21e6 Prev',
                                // right arrow (move caret)
                                'right': '\u2192',
                                // thick hollow up arrow
                                's': '\u21e7:Shift',
                                'shift': 'Shift:Shift',
                                // +/- sign for num pad
                                'sign': '\u00b1:Change Sign',
                                'space': '\u00a0:Space',
                                // right arrow to bar
                                // \u21b9 is the true tab symbol
                                't': '\u21e5:Tab',
                                'tab': '\u21e5 Tab:Tab',
                                // replaced by an image
                                'toggle': ' ',
                                // added to titles of keys
                                // accept key status when acceptValid:true
                                'valid': 'valid',
                                'invalid': 'invalid',
                                // combo key states
                                'active': 'active',
                                'disabled': 'disabled'

                            },
                            // Message added to the key title while hovering,
                            // if the mousewheel plugin exists
                            wheelMessage: 'Use mousewheel to see other keys',
                            css: {
                                // input & preview
                                input: 'ui-widget-content ui-corner-all',
                                // keyboard container
                                container: 'ui-widget-content ui-widget ui-corner-all ui-helper-clearfix',
                                // keyboard container extra class (same as container, but separate)
                                popup: '',
                                // default state
                                buttonDefault: 'ui-state-default ui-corner-all',
                                // hovered button
                                buttonHover: 'ui-state-hover',
                                // Action keys (e.g. Accept, Cancel, Tab, etc);
                                // this replaces "actionClass" option
                                buttonAction: 'ui-state-active',
                                // Active keys
                                // (e.g. shift down, meta keyset active, combo keys active)
                                buttonActive: 'ui-state-active',
                                // used when disabling the decimal button {dec}
                                // when a decimal exists in the input area
                                buttonDisabled: 'ui-state-disabled',
                                // {empty} button class name
                                buttonEmpty: 'ui-keyboard-empty'
                            },
                            // *** Useability ***
                            // Auto-accept content when clicking outside the
                            // keyboard (popup will close)
                            autoAccept: false,
                            // Auto-accept content even if the user presses escape
                            // (only works if `autoAccept` is `true`)
                            autoAcceptOnEsc: false,
                            // Prevents direct input in the preview window when true
                            lockInput: false,
                            // Prevent keys not in the displayed keyboard from being
                            // typed in
                            restrictInput: false,
                            // Additional allowed characters while restrictInput is true
                            restrictInclude: '', // e.g. 'a b foo \ud83d\ude38'

                            // Check input against validate function, if valid the
                            // accept button is clickable; if invalid, the accept
                            // button is disabled.
                            acceptValid: true,
                            // Auto-accept when input is valid; requires `acceptValid`
                            // set `true` & validate callback
                            autoAcceptOnValid: false,
                            // if acceptValid is true & the validate function returns
                            // a false, this option will cancel a keyboard close only
                            // after the accept button is pressed
                            cancelClose: true,
                            // tab to go to next, shift-tab for previous
                            // (default behavior)
                            tabNavigation: false,
                            // enter for next input; shift-enter accepts content &
                            // goes to next shift + "enterMod" + enter ("enterMod"
                            // is the alt as set below) will accept content and go
                            // to previous in a textarea
                            enterNavigation: false,
                            // mod key options: 'ctrlKey', 'shiftKey', 'altKey',
                            // 'metaKey' (MAC only)
                            // alt-enter to go to previous;
                            // shift-alt-enter to accept & go to previous
                            enterMod: 'altKey',
                            // if true, the next button will stop on the last
                            // keyboard input/textarea; prev button stops at first
                            // if false, the next button will wrap to target the
                            // first input/textarea; prev will go to the last
                            stopAtEnd: true,
                            // Set this to append the keyboard immediately after the
                            // input/textarea it is attached to. This option works
                            // best when the input container doesn't have a set width
                            // and when the "tabNavigation" option is true
                            appendLocally: false,
                            // When appendLocally is false, the keyboard will be appended
                            // to this object
                            appendTo: 'body',
                            // If false, the shift key will remain active until the
                            // next key is (mouse) clicked on; if true it will stay
                            // active until pressed again
                            stickyShift: true,
                            // Prevent pasting content into the area
                            preventPaste: false,
                            // caret places at the end of any text
                            caretToEnd: false,
                            // caret stays this many pixels from the edge of the input
                            // while scrolling left/right; use "c" or "center" to center
                            // the caret while scrolling
                            scrollAdjustment: 10,
                            // Set the max number of characters allowed in the input,
                            // setting it to false disables this option
                            maxLength: false,
                            // allow inserting characters @ caret when maxLength is set
                            maxInsert: true,
                            // Mouse repeat delay - when clicking/touching a virtual
                            // keyboard key, after this delay the key will start
                            // repeating
                            repeatDelay: 500,
                            // Mouse repeat rate - after the repeatDelay, this is the
                            // rate (characters per second) at which the key is
                            // repeated. Added to simulate holding down a real keyboard
                            // key and having it repeat. I haven't calculated the upper
                            // limit of this rate, but it is limited to how fast the
                            // javascript can process the keys. And for me, in Firefox,
                            // it's around 20.
                            repeatRate: 20,
                            // resets the keyboard to the default keyset when visible
                            resetDefault: false,
                            // Event (namespaced) on the input to reveal the keyboard.
                            // To disable it, just set it to ''.
                            openOn: 'focus',
                            // Event (namepaced) for when the character is added to the
                            // input (clicking on the keyboard)
                            keyBinding: 'mousedown touchstart',
                            // enable/disable mousewheel functionality
                            // enabling still depends on the mousewheel plugin
                            useWheel: true,
                            // combos (emulate dead keys)
                            // if user inputs `a the script converts it to à,
                            // ^o becomes ô, etc.
                            useCombos: true,
                            // if you add a new combo, you will need to update the
                            // regex below
                            combos: {
                                // uncomment out the next line, then read the Combos
                                //Regex section below
                                '<': {3: '\u2665'}, // turn <3 into ♥ - change regex below
                                'a': {e: "\u00e6"}, // ae ligature
                                'A': {E: "\u00c6"},
                                'o': {e: "\u0153"}, // oe ligature
                                'O': {E: "\u0152"}
                            },
                            // *** Methods ***
                            // Callbacks - attach a function to any of these
                            // callbacks as desired
                            initialized: function (e, keyboard, el) {},
                            beforeVisible: function (e, keyboard, el) {},
                            visible: function (e, keyboard, el) {},
                            beforeInsert: function (e, keyboard, el, textToAdd) {
                                return textToAdd;
                            },
                            change: function (e, keyboard, el) {},
                            beforeClose: function (e, keyboard, el, accepted) {},
                            accepted: function (e, keyboard, el) {},
                            canceled: function (e, keyboard, el) {},
                            restricted: function (e, keyboard, el) {},
                            hidden: function (e, keyboard, el) {},
                            // called instead of base.switchInput
                            // Go to next or prev inputs
                            // goToNext = true, then go to next input;
                            //   if false go to prev
                            // isAccepted is from autoAccept option or
                            //   true if user presses shift-enter
                            switchInput: function (keyboard, goToNext, isAccepted) {},
                            /*
                             // build key callback
                             buildKey : function( keyboard, data ) {
                             /* data = {
                             // READ ONLY
                             isAction: [boolean] true if key is an action key
                             // name... may include decimal ascii value of character
                             // prefix = 'ui-keyboard-'
                             name    : [string]  key class name suffix
                             value   : [string]  text inserted (non-action keys)
                             title   : [string]  title attribute of key
                             action  : [string]  keyaction name
                             // html includes a <span> wrapping the text
                             html    : [string]  HTML of the key;
                             // DO NOT MODIFY THE ABOVE SETTINGS
                             
                             // use to modify key HTML
                             $key    : [object]  jQuery selector of key already added to keyboard
                             }
                             * /
                             data.$key.html('<span class="ui-keyboard-text">Foo</span>');
                             return data;
                             },
                             */

                            // this callback is called just before the "beforeClose"
                            // to check the value if the value is valid, return true
                            // and the keyboard will continue as it should (close if
                            // not always open, etc)
                            // if the value is not value, return false and the clear
                            // the keyboard value ( like this
                            // "keyboard.$preview.val('');" ), if desired
                            validate: function (keyboard, value, isClosing) {
                                return true;
                            }

                        })
                                // activate the typing extension
                                .addTyping({
                                    showTyping: true,
                                    delay: 250
                                });

                        /* Combos Regex -
                         You could change $.keyboard.comboRegex so that it applies to all
                         keyboards, but if a specific layout language has a comboRegex defined,
                         it has precidence over this setting. This regex is used to match combos
                         to combine, the first part looks for the accent/letter and the second
                         part matches the following letter so lets say you want to do something
                         crazy like turn "<3" into a heart. Add this to the
                         combos '<' : { 3: "\u2665" } and add a comma to the end if needed.
                         Then change the regex to this: /([<`\'~\^\"ao])([a-z3])/mig;
                         ( first part  )( 2nd  )  */
                        $.keyboard.language.love.comboRegex = /([<`\'~\^\"ao])([a-z3])/mig;

                        /* if you look close at the regex, all that was added was "<" to the
                         beginning of the first part; some characters need to be escaped with a
                         backslash in front because they mean something else in regex. The
                         second part has a 3 added after the 'a-z', so that should cover both
                         parts :P */

                        // Typing Extension
                        $('#icon').click(function () {
                            var kb = $('#keyboard').getkeyboard();
                            // typeIn( text, delay, callback );
                            kb.reveal().typeIn(simulateTyping, 500, function () {
                                // do something after text is added
                                // kb.accept();
                            });
                        });

                    });

                }






                function keyboard_qwerty_by_type(type_name) {
                    $(function () {

                        // text that is typed when when pressing the
                        // keyboard icon (actual code using .typeIn()
                        // is at the bottom of this code block
                        var simulateTyping = "Hello World!!1\b <3";

                        // create a new language (love, awww) by copying the english language
                        // file. we're doing this just for this demo, so we can add "<3" to the
                        // combo regex
                        $.keyboard.language.love = $.extend($.keyboard.language.en);

                        $('input[type="' + type_name + '"]').keyboard({
                            // set this to ISO 639-1 language code to override language set by
                            // the layout: http://en.wikipedia.org/wiki/List_of_ISO_639-1_codes
                            // language defaults to ["en"] if not found
                            language: ['love'],
                            rtl: false,
                            // *** choose layout & positioning ***
                            // choose from 'qwerty', 'alpha',
                            // 'international', 'dvorak', 'num' or
                            // 'custom' (to use the customLayout below)
                            layout: 'qwerty',
                            customLayout: {
                                'default': [
                                    'd e f a u l t',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta1': [
                                    'm y m e t a 1',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta2': [
                                    'M Y M E T A 2',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ]
                            },
                            // Used by jQuery UI position utility
                            position: {
                                // null = attach to input/textarea;
                                // use $(sel) to attach elsewhere
                                of: null,
                                my: 'center bottom',
                                at: 'center bottom',
                                // used when "usePreview" is false
                                at2: 'center bottom'
                            },
                            // allow jQuery position utility to reposition the keyboard on
                            // window resize
                            reposition: true,
                            // true: preview added above keyboard;
                            // false: original input/textarea used
                            usePreview: true,
                            // if true, the keyboard will always be visible
                            alwaysOpen: false,
                            // give the preview initial focus when the keyboard
                            // becomes visible
                            initialFocus: true,
                            // Avoid focusing the input the keyboard is attached to
                            noFocus: false,
                            // if true, keyboard will remain open even if
                            // the input loses focus.
                            stayOpen: false,
                            // if true, keyboard will not close if you press escape.
                            ignoreEsc: false,
                            // *** change keyboard language & look ***
                            display: {
                                'meta1': '\u2666', // Diamond
                                'meta2': '\u2665', // Heart

                                // check mark (accept)
                                'a': '\u2714:Accept (Shift-Enter)',
                                'accept': 'Accept:Accept (Shift-Enter)',
                                'alt': 'AltGr:Alternate Graphemes',
                                // Left arrow (same as &larr;)
                                'b': '\u2190:Backspace',
                                'bksp': 'Bksp:Backspace',
                                // big X, close/cancel
                                'c': '\u2716:Cancel (Esc)',
                                'cancel': 'Cancel:Cancel (Esc)',
                                // clear num pad
                                'clear': 'C:Clear',
                                'combo': '\u00f6:Toggle Combo Keys',
                                // num pad decimal '.' (US) & ',' (EU)
                                'dec': '.:Decimal',
                                // down, then left arrow - enter symbol
                                'e': '\u21b5:Enter',
                                'empty': '\u00a0', // &nbsp;
                                'enter': 'Enter:Enter',
                                // left arrow (move caret)
                                'left': '\u2190',
                                // caps lock
                                'lock': '\u21ea Lock:Caps Lock',
                                'next': 'Next \u21e8',
                                'prev': '\u21e6 Prev',
                                // right arrow (move caret)
                                'right': '\u2192',
                                // thick hollow up arrow
                                's': '\u21e7:Shift',
                                'shift': 'Shift:Shift',
                                // +/- sign for num pad
                                'sign': '\u00b1:Change Sign',
                                'space': '\u00a0:Space',
                                // right arrow to bar
                                // \u21b9 is the true tab symbol
                                't': '\u21e5:Tab',
                                'tab': '\u21e5 Tab:Tab',
                                // replaced by an image
                                'toggle': ' ',
                                // added to titles of keys
                                // accept key status when acceptValid:true
                                'valid': 'valid',
                                'invalid': 'invalid',
                                // combo key states
                                'active': 'active',
                                'disabled': 'disabled'

                            },
                            // Message added to the key title while hovering,
                            // if the mousewheel plugin exists
                            wheelMessage: 'Use mousewheel to see other keys',
                            css: {
                                // input & preview
                                input: 'ui-widget-content ui-corner-all',
                                // keyboard container
                                container: 'ui-widget-content ui-widget ui-corner-all ui-helper-clearfix',
                                // keyboard container extra class (same as container, but separate)
                                popup: '',
                                // default state
                                buttonDefault: 'ui-state-default ui-corner-all',
                                // hovered button
                                buttonHover: 'ui-state-hover',
                                // Action keys (e.g. Accept, Cancel, Tab, etc);
                                // this replaces "actionClass" option
                                buttonAction: 'ui-state-active',
                                // Active keys
                                // (e.g. shift down, meta keyset active, combo keys active)
                                buttonActive: 'ui-state-active',
                                // used when disabling the decimal button {dec}
                                // when a decimal exists in the input area
                                buttonDisabled: 'ui-state-disabled',
                                // {empty} button class name
                                buttonEmpty: 'ui-keyboard-empty'
                            },
                            // *** Useability ***
                            // Auto-accept content when clicking outside the
                            // keyboard (popup will close)
                            autoAccept: false,
                            // Auto-accept content even if the user presses escape
                            // (only works if `autoAccept` is `true`)
                            autoAcceptOnEsc: false,
                            // Prevents direct input in the preview window when true
                            lockInput: false,
                            // Prevent keys not in the displayed keyboard from being
                            // typed in
                            restrictInput: false,
                            // Additional allowed characters while restrictInput is true
                            restrictInclude: '', // e.g. 'a b foo \ud83d\ude38'

                            // Check input against validate function, if valid the
                            // accept button is clickable; if invalid, the accept
                            // button is disabled.
                            acceptValid: true,
                            // Auto-accept when input is valid; requires `acceptValid`
                            // set `true` & validate callback
                            autoAcceptOnValid: false,
                            // if acceptValid is true & the validate function returns
                            // a false, this option will cancel a keyboard close only
                            // after the accept button is pressed
                            cancelClose: true,
                            // tab to go to next, shift-tab for previous
                            // (default behavior)
                            tabNavigation: false,
                            // enter for next input; shift-enter accepts content &
                            // goes to next shift + "enterMod" + enter ("enterMod"
                            // is the alt as set below) will accept content and go
                            // to previous in a textarea
                            enterNavigation: false,
                            // mod key options: 'ctrlKey', 'shiftKey', 'altKey',
                            // 'metaKey' (MAC only)
                            // alt-enter to go to previous;
                            // shift-alt-enter to accept & go to previous
                            enterMod: 'altKey',
                            // if true, the next button will stop on the last
                            // keyboard input/textarea; prev button stops at first
                            // if false, the next button will wrap to target the
                            // first input/textarea; prev will go to the last
                            stopAtEnd: true,
                            // Set this to append the keyboard immediately after the
                            // input/textarea it is attached to. This option works
                            // best when the input container doesn't have a set width
                            // and when the "tabNavigation" option is true
                            appendLocally: false,
                            // When appendLocally is false, the keyboard will be appended
                            // to this object
                            appendTo: 'body',
                            // If false, the shift key will remain active until the
                            // next key is (mouse) clicked on; if true it will stay
                            // active until pressed again
                            stickyShift: true,
                            // Prevent pasting content into the area
                            preventPaste: false,
                            // caret places at the end of any text
                            caretToEnd: false,
                            // caret stays this many pixels from the edge of the input
                            // while scrolling left/right; use "c" or "center" to center
                            // the caret while scrolling
                            scrollAdjustment: 10,
                            // Set the max number of characters allowed in the input,
                            // setting it to false disables this option
                            maxLength: false,
                            // allow inserting characters @ caret when maxLength is set
                            maxInsert: true,
                            // Mouse repeat delay - when clicking/touching a virtual
                            // keyboard key, after this delay the key will start
                            // repeating
                            repeatDelay: 500,
                            // Mouse repeat rate - after the repeatDelay, this is the
                            // rate (characters per second) at which the key is
                            // repeated. Added to simulate holding down a real keyboard
                            // key and having it repeat. I haven't calculated the upper
                            // limit of this rate, but it is limited to how fast the
                            // javascript can process the keys. And for me, in Firefox,
                            // it's around 20.
                            repeatRate: 20,
                            // resets the keyboard to the default keyset when visible
                            resetDefault: false,
                            // Event (namespaced) on the input to reveal the keyboard.
                            // To disable it, just set it to ''.
                            openOn: 'focus',
                            // Event (namepaced) for when the character is added to the
                            // input (clicking on the keyboard)
                            keyBinding: 'mousedown touchstart',
                            // enable/disable mousewheel functionality
                            // enabling still depends on the mousewheel plugin
                            useWheel: true,
                            // combos (emulate dead keys)
                            // if user inputs `a the script converts it to à,
                            // ^o becomes ô, etc.
                            useCombos: true,
                            // if you add a new combo, you will need to update the
                            // regex below
                            combos: {
                                // uncomment out the next line, then read the Combos
                                //Regex section below
                                '<': {3: '\u2665'}, // turn <3 into ♥ - change regex below
                                'a': {e: "\u00e6"}, // ae ligature
                                'A': {E: "\u00c6"},
                                'o': {e: "\u0153"}, // oe ligature
                                'O': {E: "\u0152"}
                            },
                            // *** Methods ***
                            // Callbacks - attach a function to any of these
                            // callbacks as desired
                            initialized: function (e, keyboard, el) {},
                            beforeVisible: function (e, keyboard, el) {},
                            visible: function (e, keyboard, el) {},
                            beforeInsert: function (e, keyboard, el, textToAdd) {
                                return textToAdd;
                            },
                            change: function (e, keyboard, el) {},
                            beforeClose: function (e, keyboard, el, accepted) {},
                            accepted: function (e, keyboard, el) {},
                            canceled: function (e, keyboard, el) {},
                            restricted: function (e, keyboard, el) {},
                            hidden: function (e, keyboard, el) {},
                            // called instead of base.switchInput
                            // Go to next or prev inputs
                            // goToNext = true, then go to next input;
                            //   if false go to prev
                            // isAccepted is from autoAccept option or
                            //   true if user presses shift-enter
                            switchInput: function (keyboard, goToNext, isAccepted) {},
                            /*
                             // build key callback
                             buildKey : function( keyboard, data ) {
                             /* data = {
                             // READ ONLY
                             isAction: [boolean] true if key is an action key
                             // name... may include decimal ascii value of character
                             // prefix = 'ui-keyboard-'
                             name    : [string]  key class name suffix
                             value   : [string]  text inserted (non-action keys)
                             title   : [string]  title attribute of key
                             action  : [string]  keyaction name
                             // html includes a <span> wrapping the text
                             html    : [string]  HTML of the key;
                             // DO NOT MODIFY THE ABOVE SETTINGS
                             
                             // use to modify key HTML
                             $key    : [object]  jQuery selector of key already added to keyboard
                             }
                             * /
                             data.$key.html('<span class="ui-keyboard-text">Foo</span>');
                             return data;
                             },
                             */

                            // this callback is called just before the "beforeClose"
                            // to check the value if the value is valid, return true
                            // and the keyboard will continue as it should (close if
                            // not always open, etc)
                            // if the value is not value, return false and the clear
                            // the keyboard value ( like this
                            // "keyboard.$preview.val('');" ), if desired
                            validate: function (keyboard, value, isClosing) {
                                return true;
                            }

                        })
                                // activate the typing extension
                                .addTyping({
                                    showTyping: true,
                                    delay: 250
                                });

                        /* Combos Regex -
                         You could change $.keyboard.comboRegex so that it applies to all
                         keyboards, but if a specific layout language has a comboRegex defined,
                         it has precidence over this setting. This regex is used to match combos
                         to combine, the first part looks for the accent/letter and the second
                         part matches the following letter so lets say you want to do something
                         crazy like turn "<3" into a heart. Add this to the
                         combos '<' : { 3: "\u2665" } and add a comma to the end if needed.
                         Then change the regex to this: /([<`\'~\^\"ao])([a-z3])/mig;
                         ( first part  )( 2nd  )  */
                        $.keyboard.language.love.comboRegex = /([<`\'~\^\"ao])([a-z3])/mig;

                        /* if you look close at the regex, all that was added was "<" to the
                         beginning of the first part; some characters need to be escaped with a
                         backslash in front because they mean something else in regex. The
                         second part has a 3 added after the 'a-z', so that should cover both
                         parts :P */

                        // Typing Extension
                        $('#icon').click(function () {
                            var kb = $('#keyboard').getkeyboard();
                            // typeIn( text, delay, callback );
                            kb.reveal().typeIn(simulateTyping, 500, function () {
                                // do something after text is added
                                // kb.accept();
                            });
                        });

                    });

                }



                function keyboard_qwerty_by_id(type_name) {
                    $(function () {

                        // text that is typed when when pressing the
                        // keyboard icon (actual code using .typeIn()
                        // is at the bottom of this code block
                        var simulateTyping = "Hello World!!1\b <3";

                        // create a new language (love, awww) by copying the english language
                        // file. we're doing this just for this demo, so we can add "<3" to the
                        // combo regex
                        $.keyboard.language.love = $.extend($.keyboard.language.en);

                        $('#' + type_name).keyboard({
                            // set this to ISO 639-1 language code to override language set by
                            // the layout: http://en.wikipedia.org/wiki/List_of_ISO_639-1_codes
                            // language defaults to ["en"] if not found
                            language: ['love'],
                            rtl: false,
                            // *** choose layout & positioning ***
                            // choose from 'qwerty', 'alpha',
                            // 'international', 'dvorak', 'num' or
                            // 'custom' (to use the customLayout below)
                            layout: 'qwerty',
                            customLayout: {
                                'default': [
                                    'd e f a u l t',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta1': [
                                    'm y m e t a 1',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ],
                                'meta2': [
                                    'M Y M E T A 2',
                                    '{meta1} {meta2} {accept} {cancel}'
                                ]
                            },
                            // Used by jQuery UI position utility
                            position: {
                                // null = attach to input/textarea;
                                // use $(sel) to attach elsewhere
                                of: null,
                                my: 'center bottom',
                                at: 'center bottom',
                                // used when "usePreview" is false
                                at2: 'center bottom'
                            },
                            // allow jQuery position utility to reposition the keyboard on
                            // window resize
                            reposition: true,
                            // true: preview added above keyboard;
                            // false: original input/textarea used
                            usePreview: true,
                            // if true, the keyboard will always be visible
                            alwaysOpen: false,
                            // give the preview initial focus when the keyboard
                            // becomes visible
                            initialFocus: true,
                            // Avoid focusing the input the keyboard is attached to
                            noFocus: false,
                            // if true, keyboard will remain open even if
                            // the input loses focus.
                            stayOpen: false,
                            // if true, keyboard will not close if you press escape.
                            ignoreEsc: false,
                            // *** change keyboard language & look ***
                            display: {
                                'meta1': '\u2666', // Diamond
                                'meta2': '\u2665', // Heart

                                // check mark (accept)
                                'a': '\u2714:Accept (Shift-Enter)',
                                'accept': 'Accept:Accept (Shift-Enter)',
                                'alt': 'AltGr:Alternate Graphemes',
                                // Left arrow (same as &larr;)
                                'b': '\u2190:Backspace',
                                'bksp': 'Bksp:Backspace',
                                // big X, close/cancel
                                'c': '\u2716:Cancel (Esc)',
                                'cancel': 'Cancel:Cancel (Esc)',
                                // clear num pad
                                'clear': 'C:Clear',
                                'combo': '\u00f6:Toggle Combo Keys',
                                // num pad decimal '.' (US) & ',' (EU)
                                'dec': '.:Decimal',
                                // down, then left arrow - enter symbol
                                'e': '\u21b5:Enter',
                                'empty': '\u00a0', // &nbsp;
                                'enter': 'Enter:Enter',
                                // left arrow (move caret)
                                'left': '\u2190',
                                // caps lock
                                'lock': '\u21ea Lock:Caps Lock',
                                'next': 'Next \u21e8',
                                'prev': '\u21e6 Prev',
                                // right arrow (move caret)
                                'right': '\u2192',
                                // thick hollow up arrow
                                's': '\u21e7:Shift',
                                'shift': 'Shift:Shift',
                                // +/- sign for num pad
                                'sign': '\u00b1:Change Sign',
                                'space': '\u00a0:Space',
                                // right arrow to bar
                                // \u21b9 is the true tab symbol
                                't': '\u21e5:Tab',
                                'tab': '\u21e5 Tab:Tab',
                                // replaced by an image
                                'toggle': ' ',
                                // added to titles of keys
                                // accept key status when acceptValid:true
                                'valid': 'valid',
                                'invalid': 'invalid',
                                // combo key states
                                'active': 'active',
                                'disabled': 'disabled'

                            },
                            // Message added to the key title while hovering,
                            // if the mousewheel plugin exists
                            wheelMessage: 'Use mousewheel to see other keys',
                            css: {
                                // input & preview
                                input: 'ui-widget-content ui-corner-all',
                                // keyboard container
                                container: 'ui-widget-content ui-widget ui-corner-all ui-helper-clearfix',
                                // keyboard container extra class (same as container, but separate)
                                popup: '',
                                // default state
                                buttonDefault: 'ui-state-default ui-corner-all',
                                // hovered button
                                buttonHover: 'ui-state-hover',
                                // Action keys (e.g. Accept, Cancel, Tab, etc);
                                // this replaces "actionClass" option
                                buttonAction: 'ui-state-active',
                                // Active keys
                                // (e.g. shift down, meta keyset active, combo keys active)
                                buttonActive: 'ui-state-active',
                                // used when disabling the decimal button {dec}
                                // when a decimal exists in the input area
                                buttonDisabled: 'ui-state-disabled',
                                // {empty} button class name
                                buttonEmpty: 'ui-keyboard-empty'
                            },
                            // *** Useability ***
                            // Auto-accept content when clicking outside the
                            // keyboard (popup will close)
                            autoAccept: false,
                            // Auto-accept content even if the user presses escape
                            // (only works if `autoAccept` is `true`)
                            autoAcceptOnEsc: false,
                            // Prevents direct input in the preview window when true
                            lockInput: false,
                            // Prevent keys not in the displayed keyboard from being
                            // typed in
                            restrictInput: false,
                            // Additional allowed characters while restrictInput is true
                            restrictInclude: '', // e.g. 'a b foo \ud83d\ude38'

                            // Check input against validate function, if valid the
                            // accept button is clickable; if invalid, the accept
                            // button is disabled.
                            acceptValid: true,
                            // Auto-accept when input is valid; requires `acceptValid`
                            // set `true` & validate callback
                            autoAcceptOnValid: false,
                            // if acceptValid is true & the validate function returns
                            // a false, this option will cancel a keyboard close only
                            // after the accept button is pressed
                            cancelClose: true,
                            // tab to go to next, shift-tab for previous
                            // (default behavior)
                            tabNavigation: false,
                            // enter for next input; shift-enter accepts content &
                            // goes to next shift + "enterMod" + enter ("enterMod"
                            // is the alt as set below) will accept content and go
                            // to previous in a textarea
                            enterNavigation: false,
                            // mod key options: 'ctrlKey', 'shiftKey', 'altKey',
                            // 'metaKey' (MAC only)
                            // alt-enter to go to previous;
                            // shift-alt-enter to accept & go to previous
                            enterMod: 'altKey',
                            // if true, the next button will stop on the last
                            // keyboard input/textarea; prev button stops at first
                            // if false, the next button will wrap to target the
                            // first input/textarea; prev will go to the last
                            stopAtEnd: true,
                            // Set this to append the keyboard immediately after the
                            // input/textarea it is attached to. This option works
                            // best when the input container doesn't have a set width
                            // and when the "tabNavigation" option is true
                            appendLocally: false,
                            // When appendLocally is false, the keyboard will be appended
                            // to this object
                            appendTo: 'body',
                            // If false, the shift key will remain active until the
                            // next key is (mouse) clicked on; if true it will stay
                            // active until pressed again
                            stickyShift: true,
                            // Prevent pasting content into the area
                            preventPaste: false,
                            // caret places at the end of any text
                            caretToEnd: false,
                            // caret stays this many pixels from the edge of the input
                            // while scrolling left/right; use "c" or "center" to center
                            // the caret while scrolling
                            scrollAdjustment: 10,
                            // Set the max number of characters allowed in the input,
                            // setting it to false disables this option
                            maxLength: false,
                            // allow inserting characters @ caret when maxLength is set
                            maxInsert: true,
                            // Mouse repeat delay - when clicking/touching a virtual
                            // keyboard key, after this delay the key will start
                            // repeating
                            repeatDelay: 500,
                            // Mouse repeat rate - after the repeatDelay, this is the
                            // rate (characters per second) at which the key is
                            // repeated. Added to simulate holding down a real keyboard
                            // key and having it repeat. I haven't calculated the upper
                            // limit of this rate, but it is limited to how fast the
                            // javascript can process the keys. And for me, in Firefox,
                            // it's around 20.
                            repeatRate: 20,
                            // resets the keyboard to the default keyset when visible
                            resetDefault: false,
                            // Event (namespaced) on the input to reveal the keyboard.
                            // To disable it, just set it to ''.
                            openOn: 'focus',
                            // Event (namepaced) for when the character is added to the
                            // input (clicking on the keyboard)
                            keyBinding: 'mousedown touchstart',
                            // enable/disable mousewheel functionality
                            // enabling still depends on the mousewheel plugin
                            useWheel: true,
                            // combos (emulate dead keys)
                            // if user inputs `a the script converts it to à,
                            // ^o becomes ô, etc.
                            useCombos: true,
                            // if you add a new combo, you will need to update the
                            // regex below
                            combos: {
                                // uncomment out the next line, then read the Combos
                                //Regex section below
                                '<': {3: '\u2665'}, // turn <3 into ♥ - change regex below
                                'a': {e: "\u00e6"}, // ae ligature
                                'A': {E: "\u00c6"},
                                'o': {e: "\u0153"}, // oe ligature
                                'O': {E: "\u0152"}
                            },
                            // *** Methods ***
                            // Callbacks - attach a function to any of these
                            // callbacks as desired
                            initialized: function (e, keyboard, el) {},
                            beforeVisible: function (e, keyboard, el) {},
                            visible: function (e, keyboard, el) {},
                            beforeInsert: function (e, keyboard, el, textToAdd) {
                                return textToAdd;
                            },
                            change: function (e, keyboard, el) {},
                            beforeClose: function (e, keyboard, el, accepted) {},
                            accepted: function (e, keyboard, el) {},
                            canceled: function (e, keyboard, el) {},
                            restricted: function (e, keyboard, el) {},
                            hidden: function (e, keyboard, el) {},
                            // called instead of base.switchInput
                            // Go to next or prev inputs
                            // goToNext = true, then go to next input;
                            //   if false go to prev
                            // isAccepted is from autoAccept option or
                            //   true if user presses shift-enter
                            switchInput: function (keyboard, goToNext, isAccepted) {},
                            /*
                             // build key callback
                             buildKey : function( keyboard, data ) {
                             /* data = {
                             // READ ONLY
                             isAction: [boolean] true if key is an action key
                             // name... may include decimal ascii value of character
                             // prefix = 'ui-keyboard-'
                             name    : [string]  key class name suffix
                             value   : [string]  text inserted (non-action keys)
                             title   : [string]  title attribute of key
                             action  : [string]  keyaction name
                             // html includes a <span> wrapping the text
                             html    : [string]  HTML of the key;
                             // DO NOT MODIFY THE ABOVE SETTINGS
                             
                             // use to modify key HTML
                             $key    : [object]  jQuery selector of key already added to keyboard
                             }
                             * /
                             data.$key.html('<span class="ui-keyboard-text">Foo</span>');
                             return data;
                             },
                             */

                            // this callback is called just before the "beforeClose"
                            // to check the value if the value is valid, return true
                            // and the keyboard will continue as it should (close if
                            // not always open, etc)
                            // if the value is not value, return false and the clear
                            // the keyboard value ( like this
                            // "keyboard.$preview.val('');" ), if desired
                            validate: function (keyboard, value, isClosing) {
                                return true;
                            }

                        })
                                // activate the typing extension
                                .addTyping({
                                    showTyping: true,
                                    delay: 250
                                });

                        /* Combos Regex -
                         You could change $.keyboard.comboRegex so that it applies to all
                         keyboards, but if a specific layout language has a comboRegex defined,
                         it has precidence over this setting. This regex is used to match combos
                         to combine, the first part looks for the accent/letter and the second
                         part matches the following letter so lets say you want to do something
                         crazy like turn "<3" into a heart. Add this to the
                         combos '<' : { 3: "\u2665" } and add a comma to the end if needed.
                         Then change the regex to this: /([<`\'~\^\"ao])([a-z3])/mig;
                         ( first part  )( 2nd  )  */
                        $.keyboard.language.love.comboRegex = /([<`\'~\^\"ao])([a-z3])/mig;

                        /* if you look close at the regex, all that was added was "<" to the
                         beginning of the first part; some characters need to be escaped with a
                         backslash in front because they mean something else in regex. The
                         second part has a 3 added after the 'a-z', so that should cover both
                         parts :P */

                        // Typing Extension
                        $('#icon').click(function () {
                            var kb = $('#keyboard').getkeyboard();
                            // typeIn( text, delay, callback );
                            kb.reveal().typeIn(simulateTyping, 500, function () {
                                // do something after text is added
                                // kb.accept();
                            });
                        });

                    });

                }


            </script>
            <style>


                .ui-keyboard{

                    position: fixed; /* This will be always visible and positioned where you want */
                    bottom: 0; /* place it to the bottom */
                    left: 0;
                    right: 0;
                    z-index: 9999; 
                    background-color:white;
                    width: 100%;
                    height:100%;

                } 

                .ui-keyboard-keyset-normal { 

                    width: 100%;
                    height:100%;
                }
                .ui-keyboard-button{

                    width: calc(100%/15);
                    height: calc(100%/15);
                } 


                #wrap {
                    display: block;
                    margin: 0 auto;
                    width: 200px;
                    display: none;
                }



            </style>

            <div id="wrap">
                <input id="keyboard" type="text" />
<!--                <img id="icon" src="https://mottie.github.io/Keyboard/docs/css/images/keyboard.png"  />-->
            </div>
            <?php
            $menupg = $systemAccess->get_left_navigation_menu_dtls($menuMainNowID);
            ?>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
                
                        <small><?php echo ($menupg[0]['description']); ?></small>
                    </h1>
<!--                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
                        <li class="active">Here</li>
                    </ol>-->
                </section>


                <!-- Main content -->
                <section class="content">

                    <?php
                    $hr = $menuMainNow['href'];
                    if (strpos($hr, 'http') !== false) {


                        print <<<END
                                
    <script type="text/javascript">location.href = '{$hr}';</script>

                                      
END;
                    } else {
                        include($menuMainNow['href']);
                    }
                    ?>

                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->

            <!-- Main Footer -->
            <footer id="footerr" class="main-footer">
                <!-- To the right -->
                <div class="pull-right hidden-xs">
                    Limitless Solutions 
                </div>
                <!-- Default to the left -->
                <strong>Copyright &copy; 2024 <a href="#">Miami-IT</a>.</strong> All rights reserved.
            </footer>

        </div>
        <!-- ./wrapper -->
        <script>
            $(function () {
                //Initialize Select2 Elements
                // $(".select2").select2();

                //Datemask dd/mm/yyyy
                $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
                //Datemask2 mm/dd/yyyy
                $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
                //Money Euro
                $("[data-mask]").inputmask();

                //Date range picker
                $('#reservation').daterangepicker();
                //Date range picker with time picker
                $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
                //Date range as a button
                $('#daterange-btn').daterangepicker(
                        {
                            ranges: {
                                'Today': [moment(), moment()],
                                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                                'This Month': [moment().startOf('month'), moment().endOf('month')],
                                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                            },
                            startDate: moment().subtract(29, 'days'),
                            endDate: moment()
                        },
                        function (start, end) {
                            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
                        }
                );

                //iCheck for checkbox and radio inputs
                $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                    checkboxClass: 'icheckbox_minimal-blue',
                    radioClass: 'iradio_minimal-blue'
                });
                //Red color scheme for iCheck
                $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
                    checkboxClass: 'icheckbox_minimal-red',
                    radioClass: 'iradio_minimal-red'
                });
                //Flat red color scheme for iCheck
                $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                    checkboxClass: 'icheckbox_flat-green',
                    radioClass: 'iradio_flat-green'
                });

                //Colorpicker
                $(".my-colorpicker1").colorpicker();
                //color picker with addon
                $(".my-colorpicker2").colorpicker();

                //Timepicker
                $(".timepicker").timepicker({
                    showInputs: false
                });
            });
        </script>
        <script>
            $(function () {


                //iCheck for checkbox and radio inputs
                $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                    checkboxClass: 'icheckbox_minimal-blue',
                    radioClass: 'iradio_minimal-blue'
                });
                //Red color scheme for iCheck
                $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
                    checkboxClass: 'icheckbox_minimal-red',
                    radioClass: 'iradio_minimal-red'
                });
                //Flat red color scheme for iCheck
                $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
                    checkboxClass: 'icheckbox_flat-green',
                    radioClass: 'iradio_flat-green'
                });

                $('.datepicker').datepicker({
                    format: 'yyyy-mm-dd',
                    startDate: '-30d',
                    timepicker: true
                });



                $('.datepicker2').datepicker({
                    format: 'yyyy-mm-dd',
                    startDate: '-30d',
                    timepicker: true
                });

            });

xxxx = "<?php echo $user_number ?>"
if(xxxx=='HG011181'){
//    window.location = "http://192.168.150.80/pms_pt/index.php?page=TEST%20BED&tableID=";
}else{
    
}




        </script>
    </body>
</html>
