<?php
    session_start();
    if($_SESSION){
        if($_SESSION['level']=="admin")
        {
            header("Location: on-admin");
        }
        else if($_SESSION['level']=="member")
        {
            header("Location: index");
        }
    }
    include('check-login.php');
    /* handle error */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- start: Meta -->
		<meta charset="utf-8">
		<title>INDOAPRIL</title> 
		<meta name="description" content="Minimarket, dengan, pegawai, profesional, dan, produk, berkualitas"/>
		<meta name="keywords" content="Minimarket, Toko, Swalayana, Perusahaan, PT" />
		<meta name="author" content="April"/>
	<!-- end: Meta -->

  <!-- start: Mobile Specific -->
			<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<!-- end: Mobile Specific -->

  <!-- start: CSS --> 
		<link href="style.css" rel="stylesheet">
	<!-- end: CSS -->

  <!--
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IndoApril</title>
  <link rel="icon" href="logo.ico">
  <link href="style.css" rel="stylesheet">
-->
</head>

<body x-data="{ page: 'home', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false, 'scrollTop': false }"
  x-init="
         darkMode = JSON.parse(localStorage.getItem('darkMode'));
         $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'b eh': darkMode === true}">
  <!-- ===== Header Start ===== -->
  <header class="g s r vd ya cj" :class="{ 'hh sm _k dj bl ll' : stickyMenu }"
    @scroll.window="stickyMenu = (window.pageYOffset > 20) ? true : false">
    <div class="bb ze ki xn 2xl:ud-px-0 oo wf yf i">
      <div class="vd to/4 tc wf yf">

        <a href="index.php">
          <img class="om" src="images/logo.png" alt="Logo Light" />
          <img class="xc nm" src="images/logo.png" alt="Logo Dark" />
        </a>

        <!-- Hamburger Toggle BTN -->
        <button class="po rc" @click="navigationOpen = !navigationOpen">
        <span class="rc i pf re pd">
          <span class="du-block h q vd yc">
            <span class="rc i r s eh um tg te rd eb ml jl dl"
                  :class="{ 'ue el': !navigationOpen }"></span>
            <span class="rc i r s eh um tg te rd eb ml jl fl"
                  :class="{ 'ue qr': !navigationOpen }"></span>
            <span class="rc i r s eh um tg te rd eb ml jl gl"
                  :class="{ 'ue hl': !navigationOpen }"></span>
          </span>
        </span>
      </button>

        <!-- Hamburger Toggle BTN -->
      </div>

      <div class="vd wo/4 sd qo f ho oo wf yf" :class="{ 'd hh rm sr td ud qg ug jc yh': navigationOpen }">
        <nav>
          <ul class="tc _o sf yo cg ep">
            <li><a href="index.php" class="xl" :class="{ 'mk': page === 'home' }">Home</a></li>
            <li><a href="index.php#profil" class="xl" @click="page = 'profil'" :class="{ 'mk': page === 'profil' }">
                Profil
              </a>
            </li>

            <li><a href="edit_karyawan.php#pegawai" class="xl" @click="page = 'pegawai'" :class="{ 'mk': page === 'pegawai' }">
                Pegawai
              </a>
            </li>
            </li>
           <li class="relative" x-data="{ dropdown: false }">
            <!-- Toggle Button -->
            <button 
                @click="dropdown = !dropdown" 
                class="xl tc wf yf bg flex items-center gap-2 px-4 py-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700"
                :aria-expanded="dropdown.toString()"
            >
                <?php if (!isset($_SESSION['username'])): ?>
                    Akun
                <?php else: ?>
                    <?= $_SESSION['username']; ?>
                <?php endif; ?>

                <!-- Chevron -->
                <svg :class="{ 'rotate-180': dropdown }" class="w-4 h-4 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <ul 
                x-show="dropdown" 
                x-transition.origin.top.left
                x-cloak
                @click.outside="dropdown = false"
                class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 shadow-lg rounded-md overflow-hidden z-50 focus:outline-none"
                tabindex="-1"
            >
                <?php if (!isset($_SESSION['username'])): ?>
                    <li><a href="login.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Login</a></li>
                    <li><a href="register.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Register</a></li>
                <?php else: ?>
                    <li><span class="block px-4 py-2 text-gray-500 dark:text-gray-300"><?= $_SESSION['username']; ?></span></li>
                    <li><a href="logout.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</a></li>
                <?php endif; ?>
            </ul>
        </li>
        </nav>

        <div class="tc wf ig pb no">
          <div class="pc h io pa ra" :class="navigationOpen ? '!-ud-visible' : 'd'">
            <label class="rc ab i">
              <input type="checkbox" :value="darkMode" @change="darkMode = !darkMode" class="pf vd yc uk h r za ab" />
              <!-- Icon Sun -->
              <svg :class="{ 'wn' : page === 'home', 'xh' : page === 'home' && stickyMenu }" class="th om" width="25"
                height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M12.0908 18.6363C10.3549 18.6363 8.69 17.9467 7.46249 16.7192C6.23497 15.4916 5.54537 13.8268 5.54537 12.0908C5.54537 10.3549 6.23497 8.69 7.46249 7.46249C8.69 6.23497 10.3549 5.54537 12.0908 5.54537C13.8268 5.54537 15.4916 6.23497 16.7192 7.46249C17.9467 8.69 18.6363 10.3549 18.6363 12.0908C18.6363 13.8268 17.9467 15.4916 16.7192 16.7192C15.4916 17.9467 13.8268 18.6363 12.0908 18.6363ZM12.0908 16.4545C13.2481 16.4545 14.358 15.9947 15.1764 15.1764C15.9947 14.358 16.4545 13.2481 16.4545 12.0908C16.4545 10.9335 15.9947 9.8236 15.1764 9.00526C14.358 8.18692 13.2481 7.72718 12.0908 7.72718C10.9335 7.72718 9.8236 8.18692 9.00526 9.00526C8.18692 9.8236 7.72718 10.9335 7.72718 12.0908C7.72718 13.2481 8.18692 14.358 9.00526 15.1764C9.8236 15.9947 10.9335 16.4545 12.0908 16.4545ZM10.9999 0.0908203H13.1817V3.36355H10.9999V0.0908203ZM10.9999 20.8181H13.1817V24.0908H10.9999V20.8181ZM2.83446 4.377L4.377 2.83446L6.69082 5.14828L5.14828 6.69082L2.83446 4.37809V4.377ZM17.4908 19.0334L19.0334 17.4908L21.3472 19.8046L19.8046 21.3472L17.4908 19.0334ZM19.8046 2.83337L21.3472 4.377L19.0334 6.69082L17.4908 5.14828L19.8046 2.83446V2.83337ZM5.14828 17.4908L6.69082 19.0334L4.377 21.3472L2.83446 19.8046L5.14828 17.4908ZM24.0908 10.9999V13.1817H20.8181V10.9999H24.0908ZM3.36355 10.9999V13.1817H0.0908203V10.9999H3.36355Z"
                  fill="" />
              </svg>
              <!-- Icon Sun -->
              <img class="xc nm" src="images/icon-moon.svg" alt="Moon" />
            </label>
      </div>
    </div>
  </header>

  <!-- ===== Header End ===== -->

  <main>
    <!-- ===== Hero Start ===== -->
    <section class="gj do ir hj sp jr i pg">
      <!-- Hero Images -->
      <div class="xc fn zd/2 2xl:ud-w-187.5 bd 2xl:ud-h-171.5 h q r">
        <img src="images/shape-01.svg" alt="shape" class="xc 2xl:ud-block h t -ud-left-[10%] ua" />
        <img src="images/shape-02.svg" alt="shape" class="xc 2xl:ud-block h u p va" />
        <img src="images/shape-03.svg" alt="shape" class="xc 2xl:ud-block h v w va" />
        <img src="images/shape-04.svg" alt="shape" class="h q r" />
        <img src="images/hero.png" alt="IndoApril" class="h q r ua" />
      </div>

      <!-- Hero Content -->
      <div class="bb ze ki xn 2xl:ud-px-0">
        <div class="tc _o">
          <div class="animate_left jn/2">
            <h1 class="fk vj zp or kk wm wb">SELAMAT DATANG DI INDOAPRIL</h1>
            <p class="fq">
              INDOAPRIL adalah mini market modern yang menyediakan kebutuhan harian dengan harga terjangkau,
              pelayanan ramah, dan lokasi yang mudah dijangkau. Kami hadir untuk memberikan pengalaman belanja
              yang cepat, nyaman, dan terpercaya bagi masyarakat.
            </p>


            <div class="tc tf yo zf mb">
              <a href="index.php#profil" class="ek jk lk gh gi hi rg ml il vc _d _l">
                Selengkapnya
              </a>
            </div>


          </div>
        </div>
      </div>
    </section>
    <!-- ===== Hero End ===== -->

    <!-- ===== Small Profil Start ===== -->
    <section id="profil">
      <div class="bb ze ki yn 2xl:ud-px-12.5">
        <div class="tc uf zo xf ap zf bp mq">
          <!-- Small Profil Item -->
          <div class="animate_top kn to/3 tc cg oq">
            <div class="tc wf xf cf ae cd rg mh">
              <img src="images/jam.png" alt="Icon" />
            </div>
            <div>
              <h4 class="ek yj go kk wm xb">Disiplin & Tanggung jawab</h4>
              <p>Setiap pegawai INDOAPRIL bekerja dengan penuh tanggung jawab, tepat waktu, dan mematuhi standar
                operasional perusahaan.</p>
            </div>
          </div>

          <!-- Small Profil Item -->
          <div class="animate_top kn to/3 tc cg oq">
            <div class="tc wf xf cf ae cd rg nh">
              <img src="images/kerja sama.png" alt="Icon" />
            </div>
            <div>
              <h4 class="ek yj go kk wm xb">Kerja Sama Tim</h4>
              <p>Kami percaya keberhasilan perusahaan dibangun melalui kerja sama, komunikasi, dan saling mendukung
                antar pegawai.</p>
            </div>
          </div>

          <!-- Small Profil Item -->
          <div class="animate_top kn to/3 tc cg oq">
            <div class="tc wf xf cf ae cd rg oh">
              <img src="images/bintang.png" alt="Icon" />
            </div>
            <div>
              <h4 class="ek yj go kk wm xb">Pelayanan Berkualitas</h4>
              <p>Pegawai INDOAPRIL berkomitmen memberikan pelayanan terbaik demi kepuasan pelanggan dan kemajuan
                perusahaan.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Small Profil End ===== -->

    <!-- ===== Tentang Perusahaan Start ===== -->
    <section id="tentang" class="i pg ji gp uq">
      <div class="bb ze ki yn 2xl:ud-px-12.5">
        <div class="tc uf zo xf ap zf bp mq">

          <!-- Gambar -->
          <div class="animate_top kn to/2">
            <img src="images/indoapril.png" alt="Tentang INDOAPRIL" class="rounded-xl shadow-lg w-full" />
          </div>

          <!-- Deskripsi -->
          <div class="animate_top kn to/2">
            <h2 class="ek yj go kk wm xb mb-4">
              Tentang INDOAPRIL
            </h2>

            <p class="mb-4">
              INDOAPRIL adalah perusahaan mini market modern yang hadir untuk memenuhi kebutuhan harian masyarakat
              dengan cepat, mudah, dan terjangkau.
              Kami menyediakan beragam produk berkualitas mulai dari kebutuhan pokok, makanan dan minuman, hingga produk
              rumah tangga pilihan.
            </p>

            <p>
              Dengan konsep pelayanan yang ramah, toko yang bersih dan tertata rapi, serta lokasi yang mudah dijangkau,
              INDOAPRIL berkomitmen untuk memberikan pengalaman belanja yang nyaman dan menyenangkan bagi setiap
              pelanggan.
              Didukung oleh sistem operasional yang efisien dan sumber daya manusia yang profesional, kami terus
              berinovasi mengikuti perkembangan kebutuhan konsumen.
            </p>

            <p>
              INDOAPRIL percaya bahwa mini market bukan hanya tempat berbelanja, tetapi juga bagian dari kehidupan
              sehari-hari masyarakat.
              Oleh karena itu, kami berupaya menjadi mitra terpercaya yang selalu hadir dekat dengan pelanggan.
            </p>
          </div>

        </div>
      </div>
    </section>
    <!-- ===== Tentang Perusahaan End ===== -->



    <!-- ===== Team Start ===== -->
    <section id="profil" class="i pg ji gp uq">
      <!-- Bg Shapes -->
      <span class="rc h s r vd fd/5 fh rm"></span>
      <img src="images/shape-08.svg" alt="Shape Bg" class="h q r" />
      <img src="images/shape-09.svg" alt="Shape" class="of h y z/2" />
      <img src="images/shape-10.svg" alt="Shape" class="h _ aa" />
      <img src="images/shape-11.svg" alt="Shape" class="of h m ba" />

      <!-- Section Title Start -->
      <div
        x-data="{ sectionTitle: `Perkenalkan Tim Kami`, sectionTitleText: `Tim INDOAPRIL terdiri dari individu yang profesional, berdedikasi, dan saling bekerja sama untuk menjalankan operasional perusahaan dengan baik serta memberikan pelayanan terbaik setiap hari.`}">
        <div class="animate_top bb ze rj ki xn vq">
          <h2 x-text="sectionTitle" class="fk vj pr kk wm on/5 gq/2 bb _b">
          </h2>
          <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
        </div>


      </div>
      <!-- Section Title End -->

      <div class="bb ze i va ki xn xq jb jo">
        <div class="wc qf pn xo gg cp">
          <!-- Team Item -->
          <div class="animate_top rj">
            <div class="c i pg z-1">
              <img class="vd" src="images/april.jpeg" alt="Team" />

              <div class="ef im nl il">
                <span class="h -ud-left-5 -ud-bottom-21 rc de gd gh if wa"></span>
                <span class="h s p rc vd hd mh va"></span>
                <div class="h s p vd ij jj xa">
                  <ul class="tc xf wf gg">
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="10" height="18" viewBox="0 0 10 18" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M6.66634 10.25H8.74968L9.58301 6.91669H6.66634V5.25002C6.66634 4.39169 6.66634 3.58335 8.33301 3.58335H9.58301V0.783354C9.31134 0.74752 8.28551 0.666687 7.20218 0.666687C4.93968 0.666687 3.33301 2.04752 3.33301 4.58335V6.91669H0.833008V10.25H3.33301V17.3334H6.66634V10.25Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="18" height="14" viewBox="0 0 18 14" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M17.4683 1.71333C16.8321 1.99475 16.1574 2.17956 15.4666 2.26167C16.1947 1.82619 16.7397 1.14085 16.9999 0.333333C16.3166 0.74 15.5674 1.025 14.7866 1.17917C14.2621 0.617982 13.5669 0.245803 12.809 0.120487C12.0512 -0.00482822 11.2732 0.123742 10.596 0.486211C9.91875 0.848679 9.38024 1.42474 9.06418 2.12483C8.74812 2.82492 8.67221 3.60982 8.84825 4.3575C7.46251 4.28805 6.10686 3.92794 4.86933 3.30055C3.63179 2.67317 2.54003 1.79254 1.66492 0.715833C1.35516 1.24788 1.19238 1.85269 1.19326 2.46833C1.19326 3.67667 1.80826 4.74417 2.74326 5.36917C2.18993 5.35175 1.64878 5.20232 1.16492 4.93333V4.97667C1.16509 5.78142 1.44356 6.56135 1.95313 7.18422C2.46269 7.80709 3.17199 8.23456 3.96075 8.39417C3.4471 8.53337 2.90851 8.55388 2.38576 8.45417C2.60814 9.14686 3.04159 9.75267 3.62541 10.1868C4.20924 10.6209 4.9142 10.8615 5.64159 10.875C4.91866 11.4428 4.0909 11.8625 3.20566 12.1101C2.32041 12.3578 1.39503 12.4285 0.482422 12.3183C2.0755 13.3429 3.93 13.8868 5.82409 13.885C12.2349 13.885 15.7408 8.57417 15.7408 3.96833C15.7408 3.81833 15.7366 3.66667 15.7299 3.51833C16.4123 3.02514 17.0013 2.41418 17.4691 1.71417L17.4683 1.71333Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="17" height="16" viewBox="0 0 17 16" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M3.78353 2.16665C3.78331 2.60867 3.6075 3.03251 3.29478 3.34491C2.98207 3.65732 2.55806 3.8327 2.11603 3.83248C1.674 3.83226 1.25017 3.65645 0.937761 3.34373C0.625357 3.03102 0.449975 2.60701 0.450196 2.16498C0.450417 1.72295 0.626223 1.29912 0.93894 0.986712C1.25166 0.674307 1.67567 0.498925 2.1177 0.499146C2.55972 0.499367 2.98356 0.675173 3.29596 0.98789C3.60837 1.30061 3.78375 1.72462 3.78353 2.16665V2.16665ZM3.83353 5.06665H0.500195V15.5H3.83353V5.06665ZM9.1002 5.06665H5.78353V15.5H9.06686V10.025C9.06686 6.97498 13.0419 6.69165 13.0419 10.025V15.5H16.3335V8.89165C16.3335 3.74998 10.4502 3.94165 9.06686 6.46665L9.1002 5.06665V5.06665Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <h4 class="yj go kk wm ob zb">April</h4>
            <p>Product Manager</p>
          </div>

          <!-- Team Item -->
          <div class="animate_top rj">
            <div class="c i pg z-1">
              <img class="vd" src="images/rafli.jpeg" alt="Team" />

              <div class="ef im nl il">
                <span class="h -ud-left-5 -ud-bottom-21 rc de gd gh if wa"></span>
                <span class="h s p rc vd hd mh va"></span>
                <div class="h s p vd ij jj xa">
                  <ul class="tc xf wf gg">
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="10" height="18" viewBox="0 0 10 18" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M6.66634 10.25H8.74968L9.58301 6.91669H6.66634V5.25002C6.66634 4.39169 6.66634 3.58335 8.33301 3.58335H9.58301V0.783354C9.31134 0.74752 8.28551 0.666687 7.20218 0.666687C4.93968 0.666687 3.33301 2.04752 3.33301 4.58335V6.91669H0.833008V10.25H3.33301V17.3334H6.66634V10.25Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="18" height="14" viewBox="0 0 18 14" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M17.4683 1.71333C16.8321 1.99475 16.1574 2.17956 15.4666 2.26167C16.1947 1.82619 16.7397 1.14085 16.9999 0.333333C16.3166 0.74 15.5674 1.025 14.7866 1.17917C14.2621 0.617982 13.5669 0.245803 12.809 0.120487C12.0512 -0.00482822 11.2732 0.123742 10.596 0.486211C9.91875 0.848679 9.38024 1.42474 9.06418 2.12483C8.74812 2.82492 8.67221 3.60982 8.84825 4.3575C7.46251 4.28805 6.10686 3.92794 4.86933 3.30055C3.63179 2.67317 2.54003 1.79254 1.66492 0.715833C1.35516 1.24788 1.19238 1.85269 1.19326 2.46833C1.19326 3.67667 1.80826 4.74417 2.74326 5.36917C2.18993 5.35175 1.64878 5.20232 1.16492 4.93333V4.97667C1.16509 5.78142 1.44356 6.56135 1.95313 7.18422C2.46269 7.80709 3.17199 8.23456 3.96075 8.39417C3.4471 8.53337 2.90851 8.55388 2.38576 8.45417C2.60814 9.14686 3.04159 9.75267 3.62541 10.1868C4.20924 10.6209 4.9142 10.8615 5.64159 10.875C4.91866 11.4428 4.0909 11.8625 3.20566 12.1101C2.32041 12.3578 1.39503 12.4285 0.482422 12.3183C2.0755 13.3429 3.93 13.8868 5.82409 13.885C12.2349 13.885 15.7408 8.57417 15.7408 3.96833C15.7408 3.81833 15.7366 3.66667 15.7299 3.51833C16.4123 3.02514 17.0013 2.41418 17.4691 1.71417L17.4683 1.71333Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="17" height="16" viewBox="0 0 17 16" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M3.78353 2.16665C3.78331 2.60867 3.6075 3.03251 3.29478 3.34491C2.98207 3.65732 2.55806 3.8327 2.11603 3.83248C1.674 3.83226 1.25017 3.65645 0.937761 3.34373C0.625357 3.03102 0.449975 2.60701 0.450196 2.16498C0.450417 1.72295 0.626223 1.29912 0.93894 0.986712C1.25166 0.674307 1.67567 0.498925 2.1177 0.499146C2.55972 0.499367 2.98356 0.675173 3.29596 0.98789C3.60837 1.30061 3.78375 1.72462 3.78353 2.16665V2.16665ZM3.83353 5.06665H0.500195V15.5H3.83353V5.06665ZM9.1002 5.06665H5.78353V15.5H9.06686V10.025C9.06686 6.97498 13.0419 6.69165 13.0419 10.025V15.5H16.3335V8.89165C16.3335 3.74998 10.4502 3.94165 9.06686 6.46665L9.1002 5.06665V5.06665Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <h4 class="yj go kk wm ob zb">Rafli</h4>
            <p>Product Designer</p>
          </div>

          <!-- Team Item -->
          <div class="animate_top rj">
            <div class="c i pg z-1">
              <img class="vd" src="images/april2.jpeg" alt="Team" />

              <div class="ef im nl il">
                <span class="h -ud-left-5 -ud-bottom-21 rc de gd gh if wa"></span>
                <span class="h s p rc vd hd mh va"></span>
                <div class="h s p vd ij jj xa">
                  <ul class="tc xf wf gg">
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="10" height="18" viewBox="0 0 10 18" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M6.66634 10.25H8.74968L9.58301 6.91669H6.66634V5.25002C6.66634 4.39169 6.66634 3.58335 8.33301 3.58335H9.58301V0.783354C9.31134 0.74752 8.28551 0.666687 7.20218 0.666687C4.93968 0.666687 3.33301 2.04752 3.33301 4.58335V6.91669H0.833008V10.25H3.33301V17.3334H6.66634V10.25Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="18" height="14" viewBox="0 0 18 14" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M17.4683 1.71333C16.8321 1.99475 16.1574 2.17956 15.4666 2.26167C16.1947 1.82619 16.7397 1.14085 16.9999 0.333333C16.3166 0.74 15.5674 1.025 14.7866 1.17917C14.2621 0.617982 13.5669 0.245803 12.809 0.120487C12.0512 -0.00482822 11.2732 0.123742 10.596 0.486211C9.91875 0.848679 9.38024 1.42474 9.06418 2.12483C8.74812 2.82492 8.67221 3.60982 8.84825 4.3575C7.46251 4.28805 6.10686 3.92794 4.86933 3.30055C3.63179 2.67317 2.54003 1.79254 1.66492 0.715833C1.35516 1.24788 1.19238 1.85269 1.19326 2.46833C1.19326 3.67667 1.80826 4.74417 2.74326 5.36917C2.18993 5.35175 1.64878 5.20232 1.16492 4.93333V4.97667C1.16509 5.78142 1.44356 6.56135 1.95313 7.18422C2.46269 7.80709 3.17199 8.23456 3.96075 8.39417C3.4471 8.53337 2.90851 8.55388 2.38576 8.45417C2.60814 9.14686 3.04159 9.75267 3.62541 10.1868C4.20924 10.6209 4.9142 10.8615 5.64159 10.875C4.91866 11.4428 4.0909 11.8625 3.20566 12.1101C2.32041 12.3578 1.39503 12.4285 0.482422 12.3183C2.0755 13.3429 3.93 13.8868 5.82409 13.885C12.2349 13.885 15.7408 8.57417 15.7408 3.96833C15.7408 3.81833 15.7366 3.66667 15.7299 3.51833C16.4123 3.02514 17.0013 2.41418 17.4691 1.71417L17.4683 1.71333Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                    <li>
                      <a href="#!">
                        <svg class="uh vl ml il" width="17" height="16" viewBox="0 0 17 16" fill="none"
                          xmlns="http://www.w3.org/2000/svg">
                          <path
                            d="M3.78353 2.16665C3.78331 2.60867 3.6075 3.03251 3.29478 3.34491C2.98207 3.65732 2.55806 3.8327 2.11603 3.83248C1.674 3.83226 1.25017 3.65645 0.937761 3.34373C0.625357 3.03102 0.449975 2.60701 0.450196 2.16498C0.450417 1.72295 0.626223 1.29912 0.93894 0.986712C1.25166 0.674307 1.67567 0.498925 2.1177 0.499146C2.55972 0.499367 2.98356 0.675173 3.29596 0.98789C3.60837 1.30061 3.78375 1.72462 3.78353 2.16665V2.16665ZM3.83353 5.06665H0.500195V15.5H3.83353V5.06665ZM9.1002 5.06665H5.78353V15.5H9.06686V10.025C9.06686 6.97498 13.0419 6.69165 13.0419 10.025V15.5H16.3335V8.89165C16.3335 3.74998 10.4502 3.94165 9.06686 6.46665L9.1002 5.06665V5.06665Z"
                            fill="" />
                        </svg>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <h4 class="yj go kk wm ob zb">Lia</h4>
            <p>Web Designer</p>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Team End ===== -->

    <!-- ===== Cabang  Start ===== -->
    <section class="lj tp kr">

      <div
        x-data="{ sectionTitle: `Daftar Cabang Perusahaan Minimarket INDOAPRIL`, sectionTitleText: `Informasi cabang INDOAPRIL di berbagai lokasi.`}">
        <div class="animate_top bb ze rj ki xn vq">
          <h2 x-text="sectionTitle" class="fk vj pr kk wm on/5 gq/2 bb _b">
          </h2>
          <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
        </div>


      </div>
      <!-- Section Title End -->

      <div class="bb ze ki xn yq mb en">
        <div class="wc qf pn xo ng">
          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Surabaya</h4>
            <p>Jl. Kaliwaron No.39, Mojo, Kec. Gubeng, Surabaya, Jawa Timur 60285</p>
          </div>

          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Jombang</h4>
            <p>Jl. Pattimura, Sengon, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419</p>
          </div>

          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Madiun</h4>
            <p>Jl. Dr. Sutomo No.58, Kartoharjo, Kec. Kartoharjo, Kota Madiun, Jawa Timur 63116</p>
          </div>

          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Mojokerto</h4>
            <p> Gedang Klutuk, Banjaragung, Kec. Puri, Kabupaten Mojokerto, Jawa Timur 61361</p>
          </div>

          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Tulungagung</h4>
            <p>Jl. Moch Yamin, Kutoanyar, Kec. Tulungagung, Kabupaten Tulungagung, Jawa Timur 66215</p>
          </div>

          <!-- Service Item -->
          <div class="animate_top sg oi pi zq ml il am cn _m">
            <img src="images/gedung.png" alt="Icon" />
            <h4 class="ek zj kk wm nb _b">Malang</h4>
            <p>Arjosari, Kec. Blimbing, Kota Malang, Jawa Timur</p>
          </div>
        </div>
      </div>
    </section>
    <!-- ===== Services End ===== -->

    <!-- ===== Counter Start ===== -->
    <section class="i pg qh rm ji hp">
      <img src="images/shape-11.svg" alt="Shape" class="of h ga ha ke" />
      <img src="images/shape-07.svg" alt="Shape" class="h ia o ae jf" />
      <img src="images/shape-14.svg" alt="Shape" class="h ja ka" />
      <img src="images/shape-15.svg" alt="Shape" class="h q p" />

      <div class="bb ze i va ki xn br">
        <div class="tc uf sn tn xf un gg">
          <div class="animate_top me/5 ln rj">
            <h2 class="gk vj zp or kk wm hc">785</h2>
            <p class="ek bk aq">Cabang Minimarket</p>
          </div>
          <div class="animate_top me/5 ln rj">
            <h2 class="gk vj zp or kk wm hc">865</h2>
            <p class="ek bk aq">Pelanggan Setia</p>
          </div>
          <div class="animate_top me/5 ln rj">
            <h2 class="gk vj zp or kk wm hc">352</h2>
            <p class="ek bk aq">Penghargaan</p>
          </div>
          <div class="animate_top me/5 ln rj">
            <h2 class="gk vj zp or kk wm hc">1500</h2>
            <p class="ek bk aq">Produk</p>
          </div>
        </div>
      </div>
    </section>
  </main>
  <!-- ===== Contact Start ===== -->
  <section id="support" class="i pg fh rm ji gp uq">
    <!-- Bg Shapes -->
    <img src="images/shape-06.svg" alt="Shape" class="h aa y" />
    <img src="images/shape-03.svg" alt="Shape" class="h ca u" />
    <img src="images/shape-07.svg" alt="Shape" class="h w da ee" />
    <img src="images/shape-12.svg" alt="Shape" class="h p s" />
    <img src="images/shape-13.svg" alt="Shape" class="h r q" />

    <!-- Section Title Start -->
    <div x-data="{ sectionTitle: `Let’s Stay Connected`, sectionTitleText: `Menjadi satu visi bersama INDOAPRIL.`}">
      <div class="animate_top bb ze rj ki xn vq">
        <h2 x-text="sectionTitle" class="fk vj pr kk wm on/5 gq/2 bb _b">
        </h2>
        <p class="bb on/5 wo/5 hq" x-text="sectionTitleText"></p>
      </div>


    </div>
    <!-- Section Title End -->

    <div class="i va bb ye ki xn wq jb mo">
      <div class="w-full">
        <div class="animate_top w-full i pg">
          <!-- Bg Shapes -->


          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-8 w-full place-items-center text-center">
            <div class="tc wf fg gap-8 flex flex-col items-center">

              <div class="fb">
                <h4 class="wj kk wm cc">Email</h4>
                <p><a href="#!">support@indoapril.com</a></p>
              </div>

              <div class="fb">
                <h4 class="wj kk wm cc">Lokasi</h4>
                <p>Kantor Pusat INDOAPRIL</p>
              </div>

              <div class="fb">
                <h4 class="wj kk wm cc">Telepon</h4>
                <p><a href="#!">0812-3456-7890</a></p>
              </div>

              <div class="fb">
                <h4 class="wj kk wm cc">Email Kantor</h4>
                <p><a href="#!">cs@indoapril.com</a></p>
              </div>

            </div>
          </div>




          <span class="rc nd rh tm lc fb"></span>

          <div>
            <h4 class="wj kk wm qb">Social Media</h4>
            <ul class="tc wf fg">
              <li>
                <a href="#!" class="c tc wf xf ie ld rg ml il tl">
                  <svg class="th lm ml il" width="11" height="20" viewBox="0 0 11 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M6.83366 11.3752H9.12533L10.042 7.7085H6.83366V5.87516C6.83366 4.931 6.83366 4.04183 8.667 4.04183H10.042V0.96183C9.74316 0.922413 8.61475 0.833496 7.42308 0.833496C4.93433 0.833496 3.16699 2.35241 3.16699 5.14183V7.7085H0.416992V11.3752H3.16699V19.1668H6.83366V11.3752Z"
                      fill="" />
                  </svg>
                </a>
              </li>
              <li>
                <a href="#!" class="c tc wf xf ie ld rg ml il tl">
                  <svg class="th lm ml il" width="20" height="16" viewBox="0 0 20 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M19.3153 2.18484C18.6155 2.4944 17.8733 2.6977 17.1134 2.78801C17.9144 2.30899 18.5138 1.55511 18.8001 0.666844C18.0484 1.11418 17.2244 1.42768 16.3654 1.59726C15.7885 0.979958 15.0238 0.57056 14.1901 0.432713C13.3565 0.294866 12.5007 0.436294 11.7558 0.835009C11.0108 1.23372 10.4185 1.86739 10.0708 2.63749C9.72313 3.40759 9.63963 4.27098 9.83327 5.09343C8.30896 5.01703 6.81775 4.62091 5.45645 3.93079C4.09516 3.24067 2.89423 2.27197 1.93161 1.08759C1.59088 1.67284 1.41182 2.33814 1.41278 3.01534C1.41278 4.34451 2.08928 5.51876 3.11778 6.20626C2.50912 6.1871 1.91386 6.02273 1.38161 5.72685V5.77451C1.38179 6.65974 1.68811 7.51766 2.24864 8.20282C2.80916 8.88797 3.58938 9.3582 4.45703 9.53376C3.89201 9.68688 3.29956 9.70945 2.72453 9.59976C2.96915 10.3617 3.44595 11.0281 4.08815 11.5056C4.73035 11.9831 5.50581 12.2478 6.30594 12.2627C5.51072 12.8872 4.60019 13.3489 3.62642 13.6213C2.65264 13.8938 1.63473 13.9716 0.630859 13.8503C2.38325 14.9773 4.4232 15.5756 6.50669 15.5737C13.5586 15.5737 17.415 9.73176 17.415 4.66535C17.415 4.50035 17.4104 4.33351 17.4031 4.17035C18.1537 3.62783 18.8016 2.95578 19.3162 2.18576L19.3153 2.18484Z"
                      fill="" />
                  </svg>
                </a>
              </li>
              <li>
                <a href="#!" class="c tc wf xf ie ld rg ml il tl">
                  <svg class="th lm ml il" width="19" height="18" viewBox="0 0 19 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M4.36198 2.58327C4.36174 3.0695 4.16835 3.53572 3.82436 3.87937C3.48037 4.22301 3.01396 4.41593 2.52773 4.41569C2.0415 4.41545 1.57528 4.22206 1.23164 3.87807C0.887991 3.53408 0.69507 3.06767 0.695313 2.58144C0.695556 2.09521 0.888943 1.62899 1.23293 1.28535C1.57692 0.941701 2.04333 0.748781 2.52956 0.749024C3.01579 0.749267 3.48201 0.942654 3.82566 1.28664C4.1693 1.63063 4.36222 2.09704 4.36198 2.58327ZM4.41698 5.77327H0.750313V17.2499H4.41698V5.77327ZM10.2103 5.77327H6.56198V17.2499H10.1736V11.2274C10.1736 7.87244 14.5461 7.56077 14.5461 11.2274V17.2499H18.167V9.98077C18.167 4.32494 11.6953 4.53577 10.1736 7.31327L10.2103 5.77327Z"
                      fill="" />
                  </svg>
                </a>
              </li>
              <li>
                <a href="#!" class="c tc wf xf ie ld rg ml il tl">
                  <svg class="th lm ml il" width="22" height="14" viewBox="0 0 22 14" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M6.82308 0.904297C7.40883 0.904297 7.95058 0.95013 8.44558 1.0858C8.89476 1.16834 9.32351 1.33772 9.70783 1.58446C10.069 1.81088 10.3394 2.12896 10.5191 2.53688C10.6997 2.9448 10.7895 3.44438 10.7895 3.98796C10.7895 4.62321 10.6547 5.1668 10.3394 5.57471C10.069 5.98355 9.61799 6.34563 9.07716 6.61788C9.84349 6.84521 10.4292 7.25313 10.7895 7.79672C11.1507 8.34122 11.3762 9.02138 11.3762 9.7923C11.3762 10.4275 11.2405 10.9711 11.015 11.4249C10.7895 11.8786 10.4292 12.2865 10.0232 12.5588C9.58205 12.8506 9.09443 13.0651 8.58124 13.1931C8.04041 13.3297 7.49958 13.4205 6.95874 13.4205H0.916992V0.904297H6.82308ZM6.46191 5.98263C6.95783 5.98263 7.36391 5.84696 7.67924 5.62055C7.99458 5.39413 8.13024 4.9853 8.13024 4.48663C8.13024 4.21438 8.08441 3.94213 7.99458 3.76155C7.90474 3.58005 7.76908 3.44346 7.58941 3.3078C7.40883 3.21705 7.22824 3.1263 7.00274 3.08138C6.77724 3.03555 6.55266 3.03555 6.28133 3.03555H3.66699V5.98355H6.46283L6.46191 5.98263ZM6.59758 11.3341C6.86799 11.3341 7.13841 11.2883 7.36391 11.2434C7.59159 11.2001 7.80692 11.1071 7.99458 10.9711C8.17826 10.8384 8.33193 10.6685 8.44558 10.4725C8.53541 10.246 8.62616 9.9738 8.62616 9.65663C8.62616 9.02138 8.44558 8.56763 8.08533 8.25046C7.72416 7.97822 7.22824 7.84255 6.64249 7.84255H3.66699V11.335H6.59758V11.3341ZM15.2986 11.2883C15.6588 11.6513 16.1997 11.8328 16.9211 11.8328C17.417 11.8328 17.868 11.6971 18.2282 11.4707C18.5894 11.1985 18.8149 10.9262 18.9047 10.654H21.1139C20.7527 11.742 20.2119 12.513 19.4914 13.0116C18.7691 13.4654 17.9129 13.7376 16.8762 13.7376C16.2128 13.7396 15.5551 13.6165 14.9374 13.3746C14.3816 13.1661 13.886 12.8235 13.4946 12.3773C13.0759 11.9598 12.7665 11.4457 12.5935 10.8804C12.368 10.291 12.2772 9.65663 12.2772 8.93063C12.2772 8.25047 12.368 7.61613 12.5935 7.0258C12.8103 6.45755 13.1311 5.93468 13.5395 5.48396C13.9456 5.07605 14.4415 4.71396 14.9823 4.48663C15.5843 4.24469 16.2274 4.12143 16.8762 4.12363C17.6425 4.12363 18.319 4.26021 18.9047 4.57738C19.4914 4.89455 19.9415 5.25755 20.3027 5.80205C20.6711 6.32503 20.9456 6.90819 21.1139 7.52538C21.2037 8.15972 21.2487 8.79497 21.2037 9.52005H14.667C14.667 10.246 14.9374 10.9262 15.2986 11.2892V11.2883ZM18.1384 6.52713C17.8231 6.20996 17.3272 6.02846 16.7405 6.02846C16.3353 6.02846 16.0191 6.11922 15.7487 6.25488C15.4782 6.39147 15.2986 6.57297 15.118 6.75447C14.952 6.92978 14.8422 7.15067 14.8027 7.3888C14.7568 7.61613 14.7119 7.79672 14.7119 7.97822H18.7691C18.6792 7.29805 18.4537 6.84522 18.1384 6.52713ZM14.1711 1.76596H19.2201V2.99063H14.172V1.76596H14.1711Z"
                      fill="" />
                  </svg>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===== Contact End ===== -->

  <!-- ====== Back To Top Start ===== -->
  <button class="xc wf xf ie ld vg sr gh tr g sa ta _a" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
    @scroll.window="scrollTop = (window.pageYOffset > 50) ? true : false" :class="{ 'uc' : scrollTop }">
    <svg class="uh se qd" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
      <path
        d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z" />
    </svg>
  </button>

  <!-- ====== Back To Top End ===== -->

  <script>
    //  Pricing Table
    const setup = () => {
      return {
        isNavOpen: false,

        billPlan: 'monthly',

        plans: [
          {
            name: 'Starter',
            price: {
              monthly: 29,
              annually: 29 * 12 - 199,
            },
            features: ['400 GB Storaget', 'Unlimited Photos & Videos', 'Exclusive Support'],
          },
          {
            name: 'Growth Plan',
            price: {
              monthly: 59,
              annually: 59 * 12 - 100,
            },
            features: ['400 GB Storaget', 'Unlimited Photos & Videos', 'Exclusive Support'],
          },
          {
            name: 'Business',
            price: {
              monthly: 139,
              annually: 139 * 12 - 100,
            },
            features: ['400 GB Storaget', 'Unlimited Photos & Videos', 'Exclusive Support'],
          },
        ],
      };
    };
  </script>
  <script defer src="bundle.js"></script>
</body>

</html>