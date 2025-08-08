   <?php include('header.php');




   
    $sql = "select * from `main`";
    $res = mysqli_query($connection, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            
            $image_logo = $row['image-logo'];
            $image_bg = $row['image-bg'];
            $title = $row['address'];
            $details = $row['detail'];
            
    ?>


           <!--  start  header -->
           <header style="background: url(<?php echo "c_panel/uploads/" . $row['image-bg'];   ?>) no-repeat center center ;">
               <div class="background">


                   <div class="container">
                       <div class="content">

                           <div class="logo">
                               <img src="<?php echo "c_panel/uploads/" . $row['image-logo'];   ?>" alt="">
                           </div>


                           <div class="navbar">
                               <ul>
                                   <li class="link mark"><a href="#">الرئيسية</a></li>
                                   <li class="link "><a href="#boxes-section">نشاطاتنا</a></li>
                                   <li class="link "><a href="#sayes-section">أولياء الأمور</a></li>
                                   <li class="link "><a href="#news-section">الأخبار </a></li>
                                   <li class="link "><a href="#contact">من نحن</a></li>
                                   <li class="link "><a href="#footer">اتصل بنا</a></li>
                                   <li class="link "><a href="login.php">تسجيل الدخول</a></li>
                               </ul>
                               <div class="menu-toggle">
                                   <div class="bar"></div>
                                   <div class="bar"></div>
                                   <div class="bar"></div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
               <div class="welcom">
                   <div class="container">
                       <div class="content">
                           <h1> <?php echo $row['address'];   ?></h1>
                           <p><?php echo $row['detail'];   ?></p>
                           <a href="#" class="btn">تعرف أكثر</a>
                       </div>

                   </div>
               </div>
           </header>
   <?php
        }
    }

    ?>
   <!--  end  header -->

   <!-- start section boxes -->

   <section class="boxes-section" id="boxes-section">
       <div class="container">
           <div class="boxes">
               <?php
                $sql = "select * from `sections`";
                $res = mysqli_query($connection, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $image = $row['image'];
                        $title = $row['title'];
                        $details = $row['details'];
                        $classe = $row['class-bg'];
                ?>

                       <div class="box box<?php echo $row['class-bg'];   ?>">
                           <img src="<?php echo "c_panel/uploads/" . $row['image'];   ?> " alt="" width="70" height="70">
                           <h3>
                               <?php echo $row['title'];   ?>
                           </h3>
                           <p><?php echo $row['details'];   ?></p>

                       </div>

               <?php
                    }
                }

                ?>



           </div>
       </div>
   </section>
   <!--  end section boxes -->

   <!--  start section news -->
   <section class="news-section" id="news-section">
       <div class="container">
           <div class="content">
               <div class="title">
                   <h1>اخر الأخبار</h1>
                   <p>تابع أخبارنا</p>
               </div>


               <div class="cards">
                   <?php
                    $sql = "select * from `news`";
                    $res = mysqli_query($connection, $sql);
                    if ($res) {
                        while ($row = mysqli_fetch_assoc($res)) {
                            $id = $row['id'];
                            $image = $row['image'];
                            $section = $row['section'];
                            $date = $row['date'];
                            $title = $row['title'];
                            $details = $row['details'];

                    ?>

                           <div class="card one-card">
                               <img src="<?php echo "c_panel/uploads/" . $row['image'];   ?>" alt="">
                               <h5><?php echo $row['section'];   ?></h5>
                               <div class="art">
                                   <div class="date">
                                       <i class="fa fa-clock-o"></i>
                                       <span><?php echo $row['date'];   ?></span>
                                   </div>
                                   <h2> <?php echo $row['title'];   ?> </h2>
                                   <p> <?php echo $row['details'];   ?> </p>
                                   <a href="#" class="btn">تعرف أكثر</a>
                               </div>
                           </div>

                   <?php
                        }
                    }

                    ?>
               </div>
           </div>
       </div>
       </div>
   </section>
   <!--  end section news -->

   <!--  start section aims -->
   <section class="aims-section" id="aims-section" style="background-image: url(images/bg-aims.png) ;">
       <div class="bg">
           <div class="container">
               <div class="content">
                   <div class="title">
                       <h1>أهداف مدارسنا</h1>
                       <p>احصائيات</p>
                   </div>
                   <div class="numbers">

                       <?php
                        $sql = "select * from `aims`";
                        $res = mysqli_query($connection, $sql);
                        if ($res) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                $id = $row['id'];
                                $image = $row['image'];
                                $number = $row['num'];
                                $title = $row['title'];


                        ?>
                               <div class="number one-number">
                                   <img src="<?php echo "c_panel/uploads/" . $row['image'];   ?>" alt="">
                                   <div class="num">
                                       <h1><?php echo $row['num'];   ?></h1>
                                       <p><?php echo $row['title'];   ?> </p>
                                   </div>
                               </div>

                       <?php
                            }
                        }

                        ?>
                   </div>
               </div>
           </div>
       </div>
   </section>
   <!--  end section aims -->

   <!--  start section sayes -->
   <section class="sayes-section" id="sayes-section">
       <div class="container">
           <div class="content">
               <div class="title">
                   <h1> أقوال أولياء الأمور</h1>
                   <p>تسعدنا آراؤكم</p>
               </div>
               <div class="boxes">


                   <?php
                    $sql = "select * from `says`";
                    $res = mysqli_query($connection, $sql);
                    if ($res) {
                        while ($row = mysqli_fetch_assoc($res)) {
                            $id = $row['id'];
                            $image = $row['image'];
                            $title = $row['title'];
                            $details = $row['details'];
                            $date = $row['date'];
                            $place = $row['place'];


                    ?>
                           <div class="box">
                               <img src="<?php echo "c_panel/uploads/" . $row['image'];   ?>" alt="">
                               <div class="say">
                                   <h3> <?php echo $row['title'];   ?></h3>
                                   <p> <?php echo $row['details'];   ?></p>
                                   <ul>
                                       <li>
                                           <i class="fa fa-clock-o" aria-hidden="true"></i>
                                           <span><?php echo $row['date'];   ?></span>
                                       </li>
                                       <li>
                                           <i class="fa fa-map-marker" aria-hidden="true"></i>
                                           <span><?php echo $row['place'];   ?></span>
                                       </li>
                                       <li>
                                           <i class="fa fa-comments-o" aria-hidden="true"></i>
                                           <a href="#">المزيد</a>
                                       </li>
                                   </ul>
                               </div>
                           </div>

                   <?php
                        }
                    }

                    ?>
               </div>
           </div>
       </div>
   </section>
   <!--  end section sayes -->

   <!--  start section contact -->
   <section class="contact" id="contact">
       <div class="container">
           <div class="content">
               <div class="img">
                   <img src="images/contact.png" alt="">
               </div>


               <div class="box one-box">
                   <h2>
                       تواصل معنا
                   </h2>
                   <ul>
                       <li class="li1">
                           <i class="fa fa-map-marker"></i>
                           <div class="one">
                               <h1>العنوان</h1>
                               <p>المملكة العربية السعودية - شارع مكة</p>
                           </div>
                       </li>
                       <li>
                           <i class="fa fa-phone"></i>
                           <span>0966059419651961</span>
                       </li>
                       <li>
                           <i class="fa fa-envelope"></i>
                           <span>Info@Innosoft.com</span>
                       </li>
                       <li>
                           <i class="fa fa-link"></i>
                           <span>www.Innosoft.com</span>
                       </li>
                   </ul>
               </div>


               <div class="box2 box">
                   <h2>مواقيت الدوام</h2>
                   <p>هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مول</p>
                   <ul>
                       <li>
                           <span class="mark">السبت - للجمعة</span>
                       </li>
                       <li>
                           <span class="time">8am - 10pm</span>
                       </li>
                       <li>
                           <span class="mark">الخميس</span>
                       </li>
                       <li>
                           <span class="time">8am - 8pm</span>
                       </li>
                   </ul>
               </div>
           </div>
       </div>
   </section>
   <!--  end section contact -->

   <!-- start section email -->
   <section class="email-section">

       <div class="content" style="background: url(images/bg-email.png) no-repeat center center;">
           <div class="box">
               <form action="#">

                   <input type="email" name="#" id="#" class="email" placeholder="أدخل ايميلك">
               </form>
               <div class="img">
                   <img src="images/email-input.png" alt="">
               </div>

           </div>

       </div>

   </section>
   <!-- end section email -->

   <!-- start footer -->
   <footer id="footer">
       <div class="container">
           <div class="content">
               <h1>
                   المدارس الأميرية
               </h1>
               <p>هذا النص هو مثال لنص يمكن أن يستبدل في نفس المساحة، لقد تم توليد هذا النص من مولد النص العربى، حيث يمكنك أن تولد مثل هذا
                   النص أو العديد من النصوص الأخرى إضافة إلى زيادة عدد الحروف التى يولدها التطبيق.</p>
               <ul>
                   <li>
                       <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                   </li>
                   <li>
                       <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                   </li>
                   <li>
                       <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                   </li>
                   <li>
                       <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                   </li>
               </ul>
           </div>
       </div>
   </footer>

   <!-- end footer -->

   <?php include('footer.php'); ?>