<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!--
        PLACEHOLDERS PARA CONFIRMAR ANTES DE PUBLICAR:
        1) Instagram: procure "instagram.com/limpecenter" — confirme se é o @ correto
        2) CNPJ do rodapé: procure "00.000.000/0001-00"
        Nome, e-mail (contato@limpecenter.com.br), WhatsApp (5511976890633) e logo já vieram confirmados.
    -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LimpeCenter &#8211; Limpeza Pós-Obra</title>
    <meta name="description" content="Limpeza pós-obra profissional: remoção de entulho, poeira, tinta e resíduos. Orçamento rápido pelo WhatsApp.">
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" href="../wp-content/uploads/2025/10/LIMPECENTER.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-dark: #1489B8;
            --blue: #1CA7E0;
            --blue-light: #46C8FA;
            --green: #8FB92E;
            --green-light: #B0CF3A;
            --dark: #142430;
            --nav-dark: #0B3E63;
            --gray: #57646D;
            --light-bg: #EEF7FB;
            --white: #FFFFFF;
            --whatsapp: #25D366;
            --whatsapp-dark: #1DA851;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            color: var(--dark);
            background: var(--white);
            line-height: 1.6;
        }
        h1, h2, h3, h4 {
            font-family: 'Poppins', sans-serif;
            margin: 0 0 16px;
            line-height: 1.25;
        }
        p { margin: 0 0 12px; color: var(--gray); }
        .wrap { max-width: 1140px; margin: 0 auto; padding: 0 24px; }
        section { padding: 72px 0; scroll-margin-top: 76px; }
        .eyebrow {
            display: inline-block;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--whatsapp);
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            text-decoration: none;
            padding: 16px 28px;
            border-radius: 8px;
            transition: transform 0.15s ease, background 0.15s ease;
            white-space: nowrap;
        }
        .btn:hover { background: var(--whatsapp-dark); transform: translateY(-2px); }
        .btn svg { width: 20px; height: 20px; fill: var(--white); flex: none; }
        .btn-sm { padding: 10px 18px; font-size: 13px; border-radius: 7px; }
        .btn-sm svg { width: 17px; height: 17px; }

        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: linear-gradient(90deg, var(--nav-dark) 0px, var(--nav-dark) 140px, var(--white) 480px);
            padding: 12px 0;
            box-shadow: 0 2px 14px rgba(20,36,48,0.12);
        }
        .navbar .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .navbar-logo { display: flex; align-items: center; }
        .navbar-logo img { height: 42px; width: auto; display: block; }
        .navbar-menu { display: flex; align-items: center; gap: 32px; }
        .navbar-menu a {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14.5px;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: 0.2px;
        }
        .navbar-menu a:hover { color: var(--blue); }
        @media (max-width: 640px) {
            .navbar-menu { display: none; }
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-image: linear-gradient(100deg, rgba(0,0,0,0.82) 42%, rgba(0,0,0,0.42) 100%), url('../wp-content/uploads/2025/10/Como-fazer-a-limpeza-pos-obra-da-forma-correta.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: var(--white);
            padding: 140px 0 80px;
        }
        .hero-inner { max-width: 620px; text-align: left; }
        .hero h1 { font-size: clamp(30px, 4.2vw, 50px); font-weight: 800; color: var(--white); }
        .hero p { color: #E6EEF3; font-size: clamp(16px, 1.6vw, 19px); max-width: 560px; margin: 0 0 32px; }
        .hero .btn { font-size: 16px; padding: 18px 34px; }

        @media (max-width: 600px) {
            .hero { min-height: auto; padding: 110px 0 60px; text-align: center; }
            .hero-inner { text-align: center; margin: 0 auto; }
            .hero p { margin-left: auto; margin-right: auto; }
            .hero .btn { width: 100%; justify-content: center; }
        }

        /* BARRAS DE PROGRESSO (dentro do Sobre Nós) */
        .stat2-row { margin-bottom: 25px; }
        .stat2-row:last-child { margin-bottom: 0; }
        .stat2-label-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 8px; }
        .stat2-label { color: #444444; font-weight: 700; font-size: 15px; }
        .stat2-value { color: var(--blue-dark); font-weight: 700; font-size: 15px; text-align: right; white-space: nowrap; }
        .stat2-bar-track { height: 10px; background: #DDDDDD; border-radius: 5px; overflow: hidden; }
        .stat2-bar-fill {
            height: 100%;
            width: 0%;
            background: var(--blue-dark);
            border-radius: 5px;
            transition: width 1.4s ease;
        }

        /* QUEM SOMOS / SOBRE */
        .about { background: #F5F5F5; padding: 70px 0; }
        .about .wrap { display: grid; grid-template-columns: 2fr 3fr; gap: 48px; align-items: center; }
        .about-images { position: relative; width: 100%; min-height: 480px; }
        .about-img-back {
            position: absolute;
            top: 0;
            left: 0;
            width: 85%;
            height: 380px;
            border-radius: 8px;
            overflow: hidden;
        }
        .about-img-front {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 60%;
            height: 260px;
            border-radius: 12px;
            border: 3px solid var(--blue-dark);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            overflow: hidden;
            z-index: 2;
        }
        .about-img-back img, .about-img-front img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .about-content h2 { color: var(--dark); font-weight: 800; font-size: clamp(26px, 3vw, 34px); }
        .about-subtitle {
            display: block;
            color: var(--blue-light);
            font-style: italic;
            font-weight: 600;
            font-size: 17px;
            margin-bottom: 18px;
        }
        .about-content p { color: #444444; font-size: 16px; line-height: 1.7; margin-bottom: 16px; }
        .about-stats { margin: 12px 0 28px; }
        .about-content .btn { margin-top: 8px; }

        @media (max-width: 900px) {
            .about { padding: 40px 0; }
            .about .wrap { grid-template-columns: 1fr; gap: 28px; }
            .about-content { order: 1; padding: 0 20px; }
            .about-images {
                order: 2;
                position: static;
                min-height: auto;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .about-img-back, .about-img-front {
                position: static;
                width: 100%;
            }
            .about-img-back { height: 220px; }
            .about-img-front { height: 180px; }
            .about-content .btn { width: 100%; justify-content: center; }
        }

        /* MVV */
        .mvv { background: var(--white); }
        .mvv .wrap { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .mvv-item { position: relative; }
        .mvv-card {
            position: relative;
            z-index: 1;
            background: #E4F4FC;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 6px 24px rgba(20,36,48,0.06);
        }
        .mvv-card .icon { width: 48px; height: 48px; margin-bottom: 18px; }
        .mvv-card .icon svg { width: 100%; height: 100%; }
        .mvv-card h3 { font-size: 19px; }
        .mvv-card p { margin: 0; font-size: 15px; }

        /* marca d'água: gota realista por trás do card */
        .mvv-drop {
            position: absolute;
            z-index: 0;
            bottom: -22px;
            right: -18px;
            width: 150px;
            height: 180px;
            pointer-events: none;
            animation: dropBreathe 9s ease-in-out infinite;
        }
        .mvv-drop svg { display: block; width: 100%; height: 100%; }
        @keyframes dropBreathe {
            0%, 100% { opacity: 0.85; transform: translateY(0); }
            50% { opacity: 0.55; transform: translateY(-5px); }
        }
        @media (prefers-reduced-motion: reduce) {
            .mvv-drop { animation: none; }
        }

        /* SERVICES */
        .services-head { text-align: center; max-width: 640px; margin: 0 auto 48px; }
        .services-head h2 { font-size: clamp(24px, 3vw, 32px); }
        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .service-card {
            border: 1px solid #E5E9F0;
            border-radius: 14px;
            padding: 30px 26px;
            transition: box-shadow 0.15s ease, transform 0.15s ease;
        }
        .service-card:hover { box-shadow: 0 10px 30px rgba(20,36,48,0.10); transform: translateY(-3px); }
        .service-card .icon {
            width: 52px; height: 52px; border-radius: 12px;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .service-card .icon svg { width: 26px; height: 26px; fill: var(--blue-dark); }
        .service-card:nth-child(even) .icon svg { fill: var(--green); }
        .service-card h3 { font-size: 18px; }
        .service-card p { font-size: 14.5px; margin: 0; }

        /* CTA BAND */
        .cta-band {
            background: linear-gradient(100deg, var(--blue-dark) 0%, var(--dark) 100%);
            color: var(--white);
            text-align: center;
            padding: 56px 0;
        }
        .cta-band h3 { color: var(--white); font-size: clamp(20px, 3vw, 26px); margin-bottom: 22px; }

        /* WHY */
        .why-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 40px; }
        .why-card { text-align: center; padding: 0 12px; }
        .why-card .icon {
            width: 64px; height: 64px; border-radius: 50%;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .why-card .icon svg { width: 30px; height: 30px; fill: var(--blue); }
        .why-card:nth-child(even) .icon svg { fill: var(--green); }
        .why-card h3 { font-size: 16.5px; }
        .why-card p { font-size: 14px; margin: 0; }

        /* SERVICE AREA */
        .area { background: var(--light-bg); }
        .area-head { text-align: center; max-width: 620px; margin: 0 auto 40px; }
        .area-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .area-card { background: var(--white); border-radius: 14px; padding: 26px; text-align: center; }
        .area-card .icon svg { width: 30px; height: 30px; fill: var(--blue-dark); margin-bottom: 12px; }
        .area-card:nth-child(even) .icon svg { fill: var(--green); }
        .area-card h3 { font-size: 16px; margin: 0; }

        /* CONTACT */
        .contact-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; text-align: center; }
        .contact-card { padding: 20px; }
        .contact-card .icon {
            width: 56px; height: 56px; border-radius: 50%;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .contact-card .icon svg { width: 26px; height: 26px; fill: var(--blue-dark); }
        .contact-card:nth-child(even) .icon svg { fill: var(--green); }
        .contact-card a { color: var(--dark); text-decoration: none; font-weight: 500; }
        .contact-card a:hover { color: var(--blue); }
        .contact-card p { margin: 0; font-size: 14.5px; }

        /* FOOTER */
        footer { background: var(--dark); color: #9AA9B2; padding: 28px 0; text-align: center; font-size: 13.5px; }
        footer a { color: #C7DCE6; text-decoration: none; }
        footer a:hover { text-decoration: underline; }

        @media (max-width: 900px) {
            .hero .wrap, .about .wrap, .mvv .wrap, .services-grid, .why-grid, .area-grid, .contact-grid { grid-template-columns: 1fr; }
            .hero .wrap { text-align: center; }
            .hero-art { order: -1; }
            .contact-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .navbar { background: linear-gradient(90deg, var(--nav-dark) 0px, var(--nav-dark) 90px, var(--white) 320px); }
            .navbar-logo img { height: 34px; }
            .btn-sm span.btn-text { display: none; }
            .btn-sm { padding: 10px; border-radius: 50%; }
            .btn-sm svg { width: 20px; height: 20px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="wrap">
            <a href="#home" class="navbar-logo" aria-label="LimpeCenter">
                <img src="../wp-content/uploads/2025/10/LIMPECENTER.png" alt="LimpeCenter">
            </a>
            <nav class="navbar-menu">
                <a href="#home">Home</a>
                <a href="#sobre">Sobre Nós</a>
                <a href="#servicos">Serviços</a>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="wrap">
            <div class="hero-inner">
                <h1>Sua obra terminou e o imóvel ainda está um caos?</h1>
                <p>Limpeza Pós-Obra Profissional em São Paulo com padrão europeu, equipe certificada e resultado garantido.</p>
                <a class="btn" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Acabei%20de%20ver%20o%20site%20e%20quero%20um%20or%C3%A7amento%20para%20limpeza%20p%C3%B3s-obra.%20Pode%20me%20ajudar%3F" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.66 0-3.2-.48-4.5-1.32l-.32-.2-3.02.82.8-2.94-.21-.32A7.94 7.94 0 0 1 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8-3.58 8-8 8zm4.4-5.6c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/></svg>
                    Solicitar Orçamento Agora
                </a>
            </div>
        </div>
    </section>

    <!-- QUEM SOMOS / SOBRE -->
    <section class="about" id="sobre">
        <div class="wrap">
            <div class="about-images">
                <div class="about-img-back">
                    <img src="../wp-content/uploads/2025/10/Empresa-de-Limpeza-pos-Obra.jpg" alt="Equipe LimpeCenter trabalhando em ambiente pós-obra">
                </div>
                <div class="about-img-front">
                    <img src="../wp-content/uploads/2025/10/limpeza-pos-obra.jpg" alt="Ambiente pós-obra limpo e finalizado pela LimpeCenter">
                </div>
            </div>
            <div class="about-content">
                <h2>Sobre a LimpeCenter</h2>
                <span class="about-subtitle">De Zurique para São Paulo — o mesmo padrão de excelência</span>
                <p>A LimpeCenter nasceu da experiência real de quem viveu e trabalhou na Europa. Depois de anos atuando em Suíça, Bélgica e Portugal, trouxemos para São Paulo o padrão de limpeza que você só via em países desenvolvidos.</p>
                <p>Aqui, cada obra entregue é tratada como se fosse a nossa. Cumprimos prazos, cuidamos dos detalhes e só saímos quando o resultado está exatamente como prometido. Esse compromisso com qualidade e pontualidade é o que faz nossos clientes voltarem — e indicarem.</p>
                <p>Desde 2015, a LimpeCenter entrega resultados reais. Esses são os números de quem cumpre o que promete.</p>

                <div class="about-stats">
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Especialização em Limpeza Pós-Obra</span>
                            <span class="stat2-value">+1.500 serviços executados</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="100"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Satisfação dos Clientes</span>
                            <span class="stat2-value">98%</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="98"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Anos de Experiência no Mercado</span>
                            <span class="stat2-value">10 anos</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="100"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Equipe Certificada NR</span>
                            <span class="stat2-value">100% dos profissionais</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="100"></div>
                        </div>
                    </div>
                </div>

                <a class="btn" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Acabei%20de%20ver%20o%20site%20e%20quero%20um%20or%C3%A7amento%20para%20limpeza%20p%C3%B3s-obra.%20Pode%20me%20ajudar%3F" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.66 0-3.2-.48-4.5-1.32l-.32-.2-3.02.82.8-2.94-.21-.32A7.94 7.94 0 0 1 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8-3.58 8-8 8zm4.4-5.6c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/></svg>
                    Fale com a gente
                </a>
            </div>
        </div>
    </section>

    <!-- MISSÃO / VISÃO / VALORES -->
    <section class="mvv">
        <div class="wrap">
            <div class="mvv-item">
                <div class="mvv-drop">
                    <svg viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="dropGrad1" x1="0.2" y1="0" x2="0.8" y2="1">
                                <stop offset="0%" stop-color="#46C8FA" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#0E407D" stop-opacity="0.08"/>
                            </linearGradient>
                        </defs>
                        <path d="M50 4C34 32 12 58 12 80c0 22 17 36 38 36s38-14 38-36C88 58 66 32 50 4z" fill="url(#dropGrad1)"/>
                        <ellipse cx="37" cy="62" rx="7" ry="11" fill="#FFFFFF" opacity="0.35"/>
                    </svg>
                </div>
                <div class="mvv-card">
                    <div class="icon"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2l2.6 6.2L21 9l-5 4.4L17.5 20 12 16.6 6.5 20 8 13.4 3 9l6.4-.8L12 2z" fill="#1489B8"/></svg></div>
                    <h3>Missão</h3>
                    <p>Levar para o Brasil o padrão europeu de profissionalismo em limpeza pós-obra, com o mesmo comprometimento que aplicamos na Suíça, na Bélgica e em Portugal.</p>
                </div>
            </div>
            <div class="mvv-item">
                <div class="mvv-drop">
                    <svg viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="dropGrad2" x1="0.2" y1="0" x2="0.8" y2="1">
                                <stop offset="0%" stop-color="#46C8FA" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#0E407D" stop-opacity="0.08"/>
                            </linearGradient>
                        </defs>
                        <path d="M50 4C34 32 12 58 12 80c0 22 17 36 38 36s38-14 38-36C88 58 66 32 50 4z" fill="url(#dropGrad2)"/>
                        <ellipse cx="37" cy="62" rx="7" ry="11" fill="#FFFFFF" opacity="0.35"/>
                    </svg>
                </div>
                <div class="mvv-card">
                    <div class="icon"><svg viewBox="0 0 24 24" fill="none"><path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 11a4 4 0 110-8 4 4 0 010 8z" fill="#1CA7E0"/></svg></div>
                    <h3>Visão</h3>
                    <p>Ser a referência em limpeza pós-obra no Brasil, com a mesma excelência internacional que conquistamos na Europa desde 2015.</p>
                </div>
            </div>
            <div class="mvv-item">
                <div class="mvv-drop">
                    <svg viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="dropGrad3" x1="0.2" y1="0" x2="0.8" y2="1">
                                <stop offset="0%" stop-color="#46C8FA" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#0E407D" stop-opacity="0.08"/>
                            </linearGradient>
                        </defs>
                        <path d="M50 4C34 32 12 58 12 80c0 22 17 36 38 36s38-14 38-36C88 58 66 32 50 4z" fill="url(#dropGrad3)"/>
                        <ellipse cx="37" cy="62" rx="7" ry="11" fill="#FFFFFF" opacity="0.35"/>
                    </svg>
                </div>
                <div class="mvv-card">
                    <div class="icon"><svg viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.35-9.5-8.5C.7 9 2 5 6 5c2 0 3.5 1.2 4 2.2C10.5 6.2 12 5 14 5c4 0 5.3 4 3.5 7.5C19 16.65 12 21 12 21z" fill="#8FB92E"/></svg></div>
                    <h3>Valores</h3>
                    <p>Qualidade internacional comprovada, pontualidade e cuidado com cada detalhe — princípios que seguimos desde a nossa origem na Europa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVIÇOS -->
    <section class="services" id="servicos">
        <div class="wrap">
            <div class="services-head">
                <span class="eyebrow">Serviços oferecidos</span>
                <h2>Confira nossas soluções de limpeza pós-obra</h2>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M15 4l5 5-9 9H6v-5l9-9zm-1.5 3.5L6 15v3h3l7.5-7.5-3-3z"/></svg></div>
                    <h3>Limpeza geral pós-obra</h3>
                    <p>Remoção de poeira, resíduos de tinta, cimento e gesso em todos os cômodos.</p>
                </div>
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M4 4h16v16H4V4zm2 2v12h12V6H6zm2 2h8v2H8V8zm0 4h8v2H8v-4z"/></svg></div>
                    <h3>Vidros e fachadas</h3>
                    <p>Limpeza de vidros internos, externos e esquadrias, sem manchas ou respingos.</p>
                </div>
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M3 20h18v2H3v-2zM5 4h14v14H5V4zm2 2v10h10V6H7z"/></svg></div>
                    <h3>Tratamento de pisos</h3>
                    <p>Remoção de resíduos aderidos e preparo do piso para uso imediato.</p>
                </div>
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M9 21c-.55 0-1-.45-1-1v-1H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v11a2 2 0 01-2 2h-3v1c0 .55-.45 1-1 1H9zM5 6v11h14V6H5z"/></svg></div>
                    <h3>Limpeza final para ocupação</h3>
                    <p>Última etapa antes da entrega: espaço pronto para morar ou receber clientes.</p>
                </div>
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M6 7h12l-1 13H7L6 7zm3-4h6l1 2H8l1-2zM9 10v7m6-7v7"/></svg></div>
                    <h3>Coleta e descarte de resíduos</h3>
                    <p>Retirada de entulho e descarte responsável, seguindo a regulamentação ambiental.</p>
                </div>
                <div class="service-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 2l3 6 6 .9-4.5 4.4 1 6.2L12 16.9 6.5 19.5l1-6.2L3 8.9 9 8l3-6z"/></svg></div>
                    <h3>Serviços personalizados</h3>
                    <p>Necessidade específica? Montamos um plano sob medida para o seu projeto.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BAND -->
    <div class="cta-band">
        <div class="wrap">
            <h3>Fale agora e receba seu orçamento em minutos</h3>
            <a class="btn" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20um%20or%C3%A7amento%20de%20limpeza%20p%C3%B3s-obra." target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.66 0-3.2-.48-4.5-1.32l-.32-.2-3.02.82.8-2.94-.21-.32A7.94 7.94 0 0 1 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8-3.58 8-8 8zm4.4-5.6c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/></svg>
                Chamar no WhatsApp
            </a>
        </div>
    </div>

    <!-- POR QUE ESCOLHER -->
    <section class="why">
        <div class="wrap">
            <div class="services-head">
                <h2>Por que escolher a LimpeCenter?</h2>
            </div>
            <div class="why-grid">
                <div class="why-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 2l7 4v6c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-4z"/></svg></div>
                    <h3>Equipe experiente</h3>
                    <p>Profissionais treinados especificamente para limpeza pós-obra.</p>
                </div>
                <div class="why-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M3 13h4l2-7 4 14 2-7h6"/></svg></div>
                    <h3>Equipamentos modernos</h3>
                    <p>Técnicas e produtos adequados para cada tipo de superfície.</p>
                </div>
                <div class="why-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.5C.7 9 2 5 6 5c2 0 3.5 1.2 4 2.2C10.5 6.2 12 5 14 5c4 0 5.3 4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></div>
                    <h3>Compromisso ambiental</h3>
                    <p>Descarte responsável de resíduos e produtos de baixo impacto.</p>
                </div>
                <div class="why-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg></div>
                    <h3>Atendimento premium</h3>
                    <p>Orçamento rápido, prazos claros e comunicação direta pelo WhatsApp.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ÁREA DE ATUAÇÃO -->
    <section class="area">
        <div class="wrap">
            <div class="area-head">
                <span class="eyebrow">Nossa área de atuação</span>
                <h2>Atendemos toda a região, com foco em:</h2>
            </div>
            <div class="area-grid">
                <div class="area-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"/></svg></div>
                    <h3>Obras residenciais e comerciais</h3>
                </div>
                <div class="area-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M3 21h18M6 21V8l6-4 6 4v13M10 21v-5h4v5"/></svg></div>
                    <h3>Reformas em lojas e condomínios</h3>
                </div>
                <div class="area-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M2 21h20M4 21V10l8-6 8 6v11M8 21v-7h8v7"/></svg></div>
                    <h3>Projetos corporativos e industriais</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTATO -->
    <section class="contact">
        <div class="wrap">
            <div class="services-head">
                <h2>Informações de contato</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg></div>
                    <a href="https://wa.me/5511976890633" target="_blank" rel="noopener">(11) 99999-9999</a>
                    <p>WhatsApp</p>
                </div>
                <div class="contact-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></div>
                    <a href="mailto:contato@limpecenter.com.br">contato@limpecenter.com.br</a>
                    <p>E-mail</p>
                </div>
                <div class="contact-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M12 8v4l3 2m6-6a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <p style="color:#142430;font-weight:500;">Seg. a Sex., 8h às 18h</p>
                    <p>Horário de atendimento</p>
                </div>
                <div class="contact-card">
                    <div class="icon"><svg viewBox="0 0 24 24"><path d="M7 2h10a2 2 0 012 2v16a2 2 0 01-2 2H7a2 2 0 01-2-2V4a2 2 0 012-2zm5 4a5 5 0 100 10 5 5 0 000-10zm5.5-1a1 1 0 110 2 1 1 0 010-2z"/></svg></div>
                    <a href="https://instagram.com/limpecenter" target="_blank" rel="noopener">@limpecenter</a>
                    <p>Instagram</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="wrap">
            <p style="margin:0;color:inherit;">Copyright &copy; 2026 LimpeCenter &#8211; CNPJ: 00.000.000/0001-00</p>
        </div>
    </footer>

    <script>
        (function () {
            var bars = document.querySelectorAll('.stat2-bar-fill');
            if (!('IntersectionObserver' in window)) {
                bars.forEach(function (bar) { bar.style.width = bar.dataset.progress + '%'; });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.style.width = entry.target.dataset.progress + '%';
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 });
            bars.forEach(function (bar) { observer.observe(bar); });
        })();
    </script>
</body>
</html>
