<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASN Digital - BKN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #333;
            height: 100vh;
            overflow: hidden;
        }

        .main-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            height: 100%;
            background: linear-gradient(135deg, #007bff 0%, #00bfff 100%);
            position: relative;
            overflow: hidden;
        }

        .map-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"><defs><pattern id="dots" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="1" cy="1" r="1" fill="rgba(255, 255, 255, 0.3)"/></pattern></defs><rect width="100%" height="100%" fill="url(%23dots)"/></svg>');
            opacity: 0.6;
            z-index: 1;
        }

        .content-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 100%;
            max-width: 90%;
        }

        .welcome-text {
            color: white;
            margin-top: 0;
             font-size: 23px;
            margin-bottom: 50px;
            transition: opacity 0.5s, transform 0.5s;
        }

        .welcome-text h2 {
            font-size: 32px;
            margin-bottom: 5px;
            font-weight: normal;
            margin-top: 20px;
        }

        .welcome-text .asn-digital {
            font-weight: bold;
            font-size: 36px;
            color: #ffcc00;
        }

        .welcome-text p {
            font-size: 18px;
            margin: 0;
        }

        .welcome-text button {
            background-color: rgba(255, 255, 255, 0.685);
            color: #007bff;
            font-weight: bold;
            padding: 10px 30px;
            border: none;
            border-radius: 50px;
            cursor: default;
            font-size: 16px;
            margin-top: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .interaction-container {
            position: relative;
            width: 150px;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.5s ease-out;
        }

        .interaction-container:hover {
            transform: scale(1.2);
        }

        .bkn-logo-center {
            width: 190px;
            height: 160px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 20;
            margin-top: 100px;
            transition: transform 0.3s;
        }

        .bkn-logo-center img {
            width: 100px;
            height: auto;
        }

        .circular-menu {
            position: absolute;
            top: 0;
            left: 0;
            width: 90%;
            height: 20%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.5s;
            pointer-events: none;
        }

        .interaction-container:hover .circular-menu {
            opacity: 1;
            pointer-events: auto;
        }

        .menu-item {
            position: absolute;
            width: 120px;
            height: 120px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            font-size: 14px;
            opacity: 0;
            transform: scale(0.1);
            transition: opacity 0.5s, transform 0.5s;
            z-index: 15;
        }

        .interaction-container:hover .menu-item {
            opacity: 1;
            transform: scale(1);
        }

        .menu-item i {
            font-size: 30px;
            margin-bottom: 5px;
        }

        .privacy-terms {
            position: absolute;
            bottom: 10px;
            right: 10px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            z-index: 10;
        }


.welcome-text h2 {
    font-size: 28px;
    font-weight: 300;
    margin-bottom: 5px;
    line-height: 1.2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.asn-digital-badge {
    background-color: rgba(255, 255, 255, 0.712);
    padding: 5px 10px;
    font-size: 28px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.asn-digital-badge .asn {
    color: #e3342f;
    font-weight: 700;
}

.asn-digital-badge .digital {
    color: #3b82f6;
    font-weight: 700;
}


@media (min-width: 769px) {
  .interaction-container {
    margin-top: -40px;
    transition: transform 0.4s ease;
  }

  .interaction-container:hover .menu-item{
    transform: translateY(-40px);
  }
}


@media (max-width: 768px) {
  .interaction-container {
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    width: 100%;
    height: auto;
    margin-top: 40px;
    position: relative;
  }

  .circular-menu {
    position: relative;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 20px;
    opacity: 0;
    pointer-events: none;
    transform: translateY(-20px);
    transition: all 0.5s ease;
  }

  .circular-menu.show-menu {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
  }

  .menu-item {
    width: 85%;
    max-width: 350px;
    height: auto;
    border-radius: 10px;
    background-color: rgba(255, 255, 255, 0.97);
    color: #007bff;
    font-weight: 600;
    font-size: 17px;
    padding: 15px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
    transition: background 0.3s;
  }

  .menu-item:hover {
    background-color: #eaf3ff;
  }

  .bkn-logo-center {
    width: 130px;
    height: 130px;
    margin-bottom: 10px;
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    transition: all 0.5s ease;
    z-index: 5;
  }

  .bkn-logo-center img {
    width: 85px;
  }

  .bkn-logo-center.hide-logo {
    transform: translateY(120px);
    opacity: 0;
  }
}


@media (max-width: 480px) {
  .welcome-text h2 {
    font-size: 18px;
    flex-wrap: wrap;
  }

  .asn-digital-badge {
    font-size: 18px;
  }

  .welcome-text p {
    font-size: 13px;
  }

  .welcome-text button {
    font-size: 12px;
    padding: 6px 16px;
  }

  .bkn-logo-center {
    width: 110px;
    height: 110px;
  }

  .bkn-logo-center img {
    width: 65px;
  }

  .menu-item {
    width: 75px;
    height: 75px;
    font-size: 11px;
  }

  .menu-item i {
    font-size: 18px;
  }

  .privacy-terms {
    font-size: 10px;
  }
    }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="map-overlay"></div>

        <div class="content-wrapper">

           <div class="welcome-container">
    <div id="welcomeText" class="welcome-text">
        <h2>Selamat Datang di <span class="asn-digital-badge"><span class="asn">ASN</span> <span class="digital">DIGITAL</span></span></h2>
        <p>Platform Digital Manajemen ASN Terpadu</p>
        <button>Badan Kepegawaian Negara</button>
    </div>
</div>

            <div id="interactionContainer" class="interaction-container">

                <div class="circular-menu">
                    <a href="{{ route('pegawai.login') }}" class="menu-item login">
                        <i class="fas fa-globe"></i>
                        Login
                    </a>
                    <!-- <a href="#" class="menu-item casn">
                        <i class="fas fa-university"></i>
                        Layanan Seleksi CASN
                    </a>
                    <a href="#" class="menu-item pendukung">
                        <i class="fas fa-cog"></i>
                        Layanan Pendukung
                    </a> -->
                </div>

                <div class="bkn-logo-center">
                    <img src="/logo-bkn.png" alt="Logo BKN">
                </div>
            </div>

        </div>

        <div class="privacy-terms">
            Privacy - Terms
        </div>

    </div>

    <script>
        const container = document.getElementById('interactionContainer');
        const welcomeText = document.getElementById('welcomeText');

        container.addEventListener('mouseenter', () => {
            welcomeText.style.opacity = '0';
            welcomeText.style.transform = 'translateY(-20px)';
            welcomeText.style.pointerEvents = 'none';
        });

        container.addEventListener('mouseleave', () => {
            welcomeText.style.opacity = '1';
            welcomeText.style.transform = 'translateY(0)';
            welcomeText.style.pointerEvents = 'auto';
        });


            const bknLogo = document.querySelector('.bkn-logo-center');
            const circularMenu = document.querySelector('.circular-menu');

            if (window.innerWidth <= 768) {
                bknLogo.addEventListener('click', () => {
                bknLogo.classList.toggle('hide-logo');
                circularMenu.classList.toggle('show-menu');
                });
            }
    </script>

</body>
</html>