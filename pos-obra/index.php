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
        section { padding: 72px 0; scroll-margin-top: 108px; }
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
            z-index: 999;
            background-color: #1B3A6B;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .navbar .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; position: relative; }
        .navbar-logo { display: flex; align-items: center; gap: 10px; }
        .navbar-logo img { height: 70px; width: auto; display: block; }
        .navbar-logo-text { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 20px; color: #FFFFFF; white-space: nowrap; }
        .navbar-right { display: flex; align-items: center; gap: 36px; }
        .navbar-menu { display: flex; align-items: center; gap: 40px; }
        .navbar-menu a {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #FFFFFF;
            text-decoration: none;
            letter-spacing: 0.2px;
            transition: opacity 0.2s ease;
        }
        .navbar-menu a:hover,
        .navbar-menu a.active { opacity: 0.8; }
        .navbar-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #25D366;
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            border-radius: 25px;
            padding: 10px 20px;
            white-space: nowrap;
            transition: background 0.2s ease, transform 0.15s ease;
        }
        .navbar-cta:hover { background: var(--whatsapp-dark); transform: translateY(-1px); }
        .navbar-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            width: 32px;
            height: 32px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            margin-left: 12px;
        }
        .navbar-toggle span { display: block; width: 100%; height: 2px; background: #FFFFFF; border-radius: 2px; transition: transform 0.25s ease, opacity 0.25s ease; }
        .navbar-toggle[aria-expanded="true"] span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .navbar-toggle[aria-expanded="true"] span:nth-child(2) { opacity: 0; }
        .navbar-toggle[aria-expanded="true"] span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        @media (max-width: 900px) {
            .navbar .wrap { justify-content: flex-start; }
            .navbar-logo img { height: 50px; }
            .navbar-toggle { display: flex; }
            .navbar-right {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                margin-top: 15px;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                background-color: #1B3A6B;
                box-shadow: 0 12px 24px rgba(0,0,0,0.2);
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }
            .navbar-right.is-open { max-height: 420px; }
            .navbar-menu { flex-direction: column; align-items: stretch; gap: 0; width: 100%; }
            .navbar-menu a { padding: 14px 24px; border-bottom: 1px solid rgba(255,255,255,0.15); }
            .navbar-cta { margin: 16px 24px; justify-content: center; }
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-image: linear-gradient(100deg, rgba(8,26,42,0.92) 32%, rgba(8,38,58,0.66) 60%, rgba(11,62,99,0.22) 100%), url('../wp-content/uploads/2025/10/hero-pos-obra-limpecenter.jpg');
            background-size: cover;
            background-position: 72% 30%;
            background-repeat: no-repeat;
            color: var(--white);
            padding: 140px 0 80px;
        }
        .hero .wrap { width: 100%; }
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

        /* MVV + SERVICES: marca d'água de gotas compartilhada entre as duas seções */
        .water-section { position: relative; isolation: isolate; }
        .water-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("../wp-content/uploads/2025/10/water-drops-watermark.png");
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            opacity: 0.05;
            pointer-events: none;
            z-index: -1;
        }

        /* MVV */
        .mvv .wrap { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .mvv-item { position: relative; display: flex; }
        .mvv-card {
            position: relative;
            z-index: 1;
            width: 100%;
            background: #AAD8F0;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 6px 24px rgba(20,36,48,0.06);
        }
        .mvv-card .icon { width: 48px; height: 48px; margin-bottom: 18px; }
        .mvv-card .icon svg { width: 100%; height: 100%; }
        .mvv-card h3 { font-size: 19px; }
        .mvv-card p { margin: 0; font-size: 15px; }

        /* SERVICES */
        .services-head { text-align: center; max-width: 640px; margin: 0 auto 48px; }
        .services-head h2 { font-size: clamp(24px, 3vw, 32px); }
        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .service-card {
            position: relative;
            z-index: 1;
            background: var(--white);
            border: 1px solid #E5E9F0;
            border-radius: 14px;
            padding: 30px 26px;
            cursor: pointer;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .service-card:hover { box-shadow: 0 20px 45px rgba(20,36,48,0.18); transform: translateY(-6px); }
        .service-card .icon {
            width: 56px; height: 56px; border-radius: 12px;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 18px;
        }
        .service-card .icon svg { width: 40px; height: 40px; }
        .service-card h3 { font-size: 18px; }
        .service-card p { font-size: 14.5px; margin: 0; }

        /* DEPOIMENTOS */
        .testimonials { background: #F5F5F5; padding: 70px 0; }
        .testimonials-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
        .testimonial-card {
            position: relative;
            background: var(--white);
            border: 1px solid #EEEEEE;
            border-radius: 12px;
            padding: 34px 28px 28px;
            box-shadow: 0 4px 18px rgba(20,36,48,0.06);
        }
        .testimonial-quote {
            font-family: Georgia, 'Times New Roman', serif;
            font-weight: 700;
            font-size: 64px;
            line-height: 1;
            color: #BFE3F7;
            margin-bottom: -10px;
        }
        .testimonial-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            margin-bottom: 14px;
        }
        .testimonial-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .testimonial-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 15.5px; color: var(--dark); margin-bottom: 4px; }
        .testimonial-stars { color: #FFB800; font-size: 15px; letter-spacing: 2px; margin-bottom: 14px; }
        .testimonial-text { font-size: 14.5px; color: #444444; margin: 0; line-height: 1.65; }

        @media (max-width: 900px) {
            .testimonials { padding: 40px 0; }
        }

        /* CTA BAND */
        .cta-band {
            background: linear-gradient(100deg, var(--blue-dark) 0%, var(--dark) 100%);
            color: var(--white);
            text-align: center;
            padding: 56px 0;
        }
        .cta-band h3 { color: var(--white); font-size: clamp(20px, 3vw, 26px); margin-bottom: 22px; }

        /* WHY */
        .why { background: var(--white); }
        .why-divider { width: 60px; height: 2px; background: var(--blue-light); border: none; margin: 0 auto 22px; }
        .why-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 44px; margin-top: 48px; }
        .why-card { text-align: center; padding: 0 12px; background: var(--white); border: none; }
        .why-card .icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
        }
        .why-card .icon svg { width: 40px; height: 40px; }
        .why-card h3 { font-size: 16.5px; }
        .why-card p { font-size: 14px; margin: 0; }

        /* SERVICE AREA */
        .area { background: var(--light-bg); padding: 70px 0; }
        .area-head { text-align: center; max-width: 620px; margin: 0 auto 40px; }
        .area-subtitle { font-size: 16px; color: #666666; text-align: center; max-width: 600px; margin: 10px auto 0; }
        .area-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .area-card { background: var(--white); border-radius: 14px; padding: 26px; text-align: center; }
        .area-card .icon svg { width: 40px; height: 40px; fill: none; stroke: #1B3A6B; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; margin-bottom: 12px; }
        .area-card h3 { font-size: 16px; margin: 0; }
        .area-regions { font-size: 15px; color: #555555; text-align: center; margin-top: 30px; }

        @media (max-width: 900px) {
            .area { padding: 40px 0; }
        }

        /* CONTACT */
        .contact-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; text-align: center; }
        .contact-card { padding: 20px; }
        .contact-card .icon {
            width: 56px; height: 56px; border-radius: 50%;
            background: var(--light-bg);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .contact-card .icon svg { width: 40px; height: 40px; fill: none; stroke: #1B3A6B; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
        .contact-card a { color: var(--dark); text-decoration: none; font-weight: 500; }
        .contact-card a:hover { color: var(--blue); }
        .contact-card p { margin: 0; font-size: 14.5px; }

        /* FOOTER */
        footer { background: var(--dark); color: #9AA9B2; padding: 28px 0; text-align: center; font-size: 13.5px; }
        footer a { color: #C7DCE6; text-decoration: none; }
        footer a:hover { text-decoration: underline; }
        .footer-dot { margin: 0 6px; }
        .footer-credit { font-size: 11px; color: #888888; font-style: italic; }

        /* SCROLL REVEAL */
        .reveal-section,
        .reveal-section .reveal-item {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .reveal-section.in-view,
        .reveal-section.in-view .reveal-item {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-section .reveal-item:nth-child(1) { transition-delay: 0ms; }
        .reveal-section .reveal-item:nth-child(2) { transition-delay: 150ms; }
        .reveal-section .reveal-item:nth-child(n+3) { transition-delay: 300ms; }
        @media (prefers-reduced-motion: reduce) {
            .reveal-section,
            .reveal-section .reveal-item {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        /* WHATSAPP FLUTUANTE */
        .whatsapp-float {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--whatsapp);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(20,36,48,0.3);
            z-index: 200;
            text-decoration: none;
        }
        .whatsapp-float svg { position: relative; z-index: 1; width: 30px; height: 30px; fill: var(--white); }
        .whatsapp-float-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2px solid #25D366;
            animation: whatsappPulse 1.5s ease-out infinite;
            pointer-events: none;
        }
        @keyframes whatsappPulse {
            0% { transform: scale(1); opacity: 0.7; }
            100% { transform: scale(1.85); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .whatsapp-float-ring { animation: none; }
        }
        @media (max-width: 480px) {
            .whatsapp-float { right: 16px; bottom: 16px; width: 54px; height: 54px; }
        }

        @media (max-width: 900px) {
            .hero .wrap, .about .wrap, .mvv .wrap, .services-grid, .testimonials-grid, .why-grid, .area-grid, .contact-grid { grid-template-columns: 1fr; }
            .hero .wrap { text-align: center; }
            .hero-art { order: -1; }
            .contact-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .navbar-logo img { height: 44px; }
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
            <button class="navbar-toggle" id="navbarToggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="navbarRight">
                <span></span><span></span><span></span>
            </button>
            <div class="navbar-right" id="navbarRight">
                <nav class="navbar-menu">
                    <a href="#home">Home</a>
                    <a href="#sobre">Sobre Nós</a>
                    <a href="#servicos">Serviços</a>
                    <a href="#contato">Contato</a>
                </nav>
                <a class="navbar-cta" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20um%20or%C3%A7amento%20para%20limpeza%20p%C3%B3s-obra." target="_blank" rel="noopener">&#128172; Orçamento Grátis</a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero reveal-section" id="home">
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
    <section class="about reveal-section" id="sobre">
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
                            <span class="stat2-value">+<span class="stat-num" data-target="1500" data-duration="2000">0</span> serviços executados</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="100"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Satisfação dos Clientes</span>
                            <span class="stat2-value"><span class="stat-num" data-target="98" data-duration="1500">0</span>%</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="98"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Anos de Experiência no Mercado</span>
                            <span class="stat2-value"><span class="stat-num" data-target="10" data-duration="1000">0</span> anos</span>
                        </div>
                        <div class="stat2-bar-track">
                            <div class="stat2-bar-fill" data-progress="100"></div>
                        </div>
                    </div>
                    <div class="stat2-row">
                        <div class="stat2-label-row">
                            <span class="stat2-label">Equipe Certificada NR</span>
                            <span class="stat2-value"><span class="stat-num" data-target="100" data-duration="1500">0</span>% dos profissionais</span>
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

    <!-- MISSÃO / VISÃO / VALORES + SERVIÇOS (marca d'água compartilhada) -->
    <div class="water-section">
    <section class="mvv reveal-section">
        <div class="wrap">
            <div class="mvv-item reveal-item">
                <div class="mvv-card">
                    <div class="icon"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5"><circle cx="24" cy="24" r="18"/><circle cx="24" cy="24" r="11"/><circle cx="24" cy="24" r="4"/></svg></div>
                    <h3>Missão</h3>
                    <p>Levar para o Brasil o padrão europeu de profissionalismo em limpeza pós-obra, com o mesmo comprometimento que aplicamos na Suíça, na Bélgica e em Portugal.</p>
                </div>
            </div>
            <div class="mvv-item reveal-item">
                <div class="mvv-card">
                    <div class="icon"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5"><circle cx="24" cy="24" r="18"/><path d="M24 12L28 24L24 36L20 24Z" stroke-linejoin="round"/><circle cx="24" cy="24" r="2"/></svg></div>
                    <h3>Visão</h3>
                    <p>Ser a referência em limpeza pós-obra no Brasil, com a mesma excelência internacional que conquistamos na Europa desde 2015.</p>
                </div>
            </div>
            <div class="mvv-item reveal-item">
                <div class="mvv-card">
                    <div class="icon"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M24 6L38 12V22C38 32 32 39 24 42C16 39 10 32 10 22V12L24 6Z"/><path d="M17 24L22 29L31 19"/></svg></div>
                    <h3>Valores</h3>
                    <p>Qualidade internacional comprovada, pontualidade e cuidado com cada detalhe — princípios que seguimos desde a nossa origem na Europa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVIÇOS -->
    <section class="services reveal-section" id="servicos">
        <div class="wrap">
            <div class="services-head">
                <span class="eyebrow">Serviços oferecidos</span>
                <h2>Confira nossas soluções de limpeza pós-obra</h2>
            </div>
            <div class="services-grid">
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L21 15"/><path d="M18 14H28L32 33H14Z"/><path d="M19 14L16 33M23.5 14L23.5 33M28 14L31 33"/></svg></div>
                    <h3>Limpeza geral pós-obra</h3>
                    <p>Remoção de poeira, resíduos de tinta, cimento e gesso em todos os cômodos.</p>
                </div>
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="8" width="22" height="22" rx="2"/><path d="M17 8V30M6 19H28"/><path d="M32 6L33.5 10L37.5 11.5L33.5 13L32 17L30.5 13L26.5 11.5L30.5 10Z"/></svg></div>
                    <h3>Vidros e fachadas</h3>
                    <p>Limpeza de vidros internos, externos e esquadrias, sem manchas ou respingos.</p>
                </div>
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 4V26"/><path d="M8 26H32"/><path d="M8 26L10 32H30L32 26"/></svg></div>
                    <h3>Tratamento de pisos</h3>
                    <p>Remoção de resíduos aderidos e preparo do piso para uso imediato.</p>
                </div>
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L20 6L34 18"/><path d="M10 16V33H30V16"/><path d="M15 22L19 26L27 17"/></svg></div>
                    <h3>Limpeza final para ocupação</h3>
                    <p>Última etapa antes da entrega: espaço pronto para morar ou receber clientes.</p>
                </div>
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 14L6 9H34L32 14"/><path d="M8 14H32L29 33H11Z"/><path d="M16 20L18 25M22 18L20 26M27 20L25 25"/></svg></div>
                    <h3>Coleta e descarte de resíduos</h3>
                    <p>Retirada de entulho e descarte responsável, seguindo a regulamentação ambiental.</p>
                </div>
                <div class="service-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="6" width="20" height="26" rx="2"/><path d="M12 13H22M12 19H22M12 25H18"/><path d="M24 28L34 18L37 21L27 31L23 32Z"/></svg></div>
                    <h3>Serviços personalizados</h3>
                    <p>Necessidade específica? Montamos um plano sob medida para o seu projeto.</p>
                </div>
            </div>
        </div>
    </section>
    </div>

    <!-- DEPOIMENTOS -->
    <section class="testimonials reveal-section">
        <div class="wrap">
            <div class="services-head">
                <span class="eyebrow">O que nossos clientes dizem</span>
                <h2>Quem contratou, aprovou</h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card reveal-item">
                    <div class="testimonial-quote">&#8220;</div>
                    <div class="testimonial-avatar"><img src="../wp-content/uploads/2025/10/testimonial-lucas-ferreira.jpg" alt="Lucas Ferreira"></div>
                    <div class="testimonial-name">Lucas Ferreira</div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-text">Limparam minha reforma perfeitamente! Tiraram toda sujeira da construção e deixaram tudo brilhando. Serviço top!</p>
                </div>
                <div class="testimonial-card reveal-item">
                    <div class="testimonial-quote">&#8220;</div>
                    <div class="testimonial-avatar"><img src="../wp-content/uploads/2025/10/testimonial-roberto-lima.jpg" alt="Roberto Lima"></div>
                    <div class="testimonial-name">Roberto Lima</div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-text">A Limpe Center preparou minha casa antes da mudança perfeitamente! Tudo ficou impecável para receber meus móveis. Serviço excepcional!</p>
                </div>
                <div class="testimonial-card reveal-item">
                    <div class="testimonial-quote">&#8220;</div>
                    <div class="testimonial-avatar"><img src="../wp-content/uploads/2025/10/testimonial-claudia-mendes.jpg" alt="Claudia Mendes"></div>
                    <div class="testimonial-name">Claudia Mendes</div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-text">A Limpe Center cuida da limpeza do meu escritório há anos! Sempre impecável, funcionários educados. Parceria de confiança!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BAND -->
    <div class="cta-band reveal-section">
        <div class="wrap">
            <h3>Fale agora e receba seu orçamento em minutos</h3>
            <a class="btn" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20um%20or%C3%A7amento%20de%20limpeza%20p%C3%B3s-obra." target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.66 0-3.2-.48-4.5-1.32l-.32-.2-3.02.82.8-2.94-.21-.32A7.94 7.94 0 0 1 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8-3.58 8-8 8zm4.4-5.6c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/></svg>
                Chamar no WhatsApp
            </a>
        </div>
    </div>

    <!-- POR QUE ESCOLHER -->
    <section class="why reveal-section">
        <div class="wrap">
            <div class="services-head">
                <span class="eyebrow">Por que nos escolher</span>
                <hr class="why-divider">
                <h2>Por que escolher a LimpeCenter?</h2>
            </div>
            <div class="why-grid">
                <div class="why-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="17" cy="12" r="6"/><path d="M6 33C6 25 11 21 17 21C20 21 22.5 22 24.5 24"/><circle cx="29" cy="27" r="8"/><path d="M25 27L28 30L34 23"/></svg></div>
                    <h3>Equipe experiente</h3>
                    <p>Profissionais treinados especificamente para limpeza pós-obra.</p>
                </div>
                <div class="why-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="14" width="14" height="16" rx="3"/><path d="M21 20C28 20 32 24 32 29"/><path d="M32 29H36L34 34H30Z"/><circle cx="11" cy="34" r="2"/><circle cx="17" cy="34" r="2"/></svg></div>
                    <h3>Equipamentos modernos</h3>
                    <p>Técnicas e produtos adequados para cada tipo de superfície.</p>
                </div>
                <div class="why-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 32C8 18 18 6 32 6C32 20 22 32 8 32Z"/><path d="M10 30C16 22 22 16 30 8"/></svg></div>
                    <h3>Compromisso ambiental</h3>
                    <p>Descarte responsável de resíduos e produtos de baixo impacto.</p>
                </div>
                <div class="why-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 22C8 12 13 6 20 6C27 6 32 12 32 22"/><rect x="5" y="20" width="7" height="12" rx="3"/><rect x="28" y="20" width="7" height="12" rx="3"/><path d="M32 30C32 34 28 35 25 35"/><circle cx="23.4" cy="35" r="1.6"/></svg></div>
                    <h3>Atendimento premium</h3>
                    <p>Orçamento rápido, prazos claros e comunicação direta pelo WhatsApp.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ÁREA DE ATUAÇÃO -->
    <section class="area reveal-section">
        <div class="wrap">
            <div class="area-head">
                <span class="eyebrow">Nossa área de atuação</span>
                <h2>Atendemos toda a região, com foco em:</h2>
                <p class="area-subtitle">Atendemos obras residenciais, comerciais e industriais em toda a região metropolitana de São Paulo com agilidade e pontualidade.</p>
            </div>
            <div class="area-grid">
                <div class="area-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><rect x="10" y="4" width="20" height="32" rx="1"/><path d="M15 10H17M23 10H25M15 16H17M23 16H25M15 22H17M23 22H25M15 28H17M23 28H25"/><path d="M17 36V30H23V36"/></svg></div>
                    <h3>Obras residenciais e comerciais</h3>
                </div>
                <div class="area-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><path d="M6 14L8 6H32L34 14"/><path d="M6 14C6 16.5 8.2 18 10.5 18C12.5 18 14 16.8 14.5 15C15 16.8 16.5 18 18.5 18C20.5 18 22 16.8 22.5 15C23 16.8 24.5 18 26.5 18C28.5 18 30.5 16.5 30.5 14"/><path d="M8 17V34H32V17"/><path d="M17 34V24H23V34"/></svg></div>
                    <h3>Reformas em lojas e condomínios</h3>
                </div>
                <div class="area-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><rect x="6" y="20" width="28" height="14"/><path d="M6 20L12 14L18 20L24 14L30 20"/><path d="M27 14V7"/><path d="M25 5C25 5 27 3.5 25 2M29 4C29 4 30.5 2.5 29 1"/></svg></div>
                    <h3>Projetos corporativos e industriais</h3>
                </div>
            </div>
            <p class="area-regions">&#128205; São Paulo Capital &middot; Grande São Paulo &middot; ABC Paulista &middot; Guarulhos</p>
        </div>
    </section>

    <!-- CONTATO -->
    <section class="contact reveal-section" id="contato">
        <div class="wrap">
            <div class="services-head">
                <h2>Informações de contato</h2>
            </div>
            <div class="contact-grid">
                <div class="contact-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 4C11 4 4 11 4 20C4 23 4.9 25.8 6.4 28.2L4 36L12.2 33.7C14.5 35 17.2 35.7 20 35.7C29 35.7 36 28.7 36 19.7C36 10.7 29 4 20 4Z"/><path d="M14 17C14 17 14.5 15 16 15C17 15 17.5 16.5 17.5 17.5C17.5 19 16 20 16 21C16 22.5 18 25 20.5 26C22 26.5 23 25 23.5 24C24 23.5 25.5 24 26 24.5C26.5 25 26.7 27 25.5 28C24 29.3 21.5 29 19 27.5C16 25.7 14 22.5 13.5 20C13.2 18.5 14 17 14 17Z"/></svg></div>
                    <a href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20um%20or%C3%A7amento%20para%20limpeza%20p%C3%B3s-obra." target="_blank" rel="noopener">(11) 97689-0633</a>
                    <p>WhatsApp</p>
                </div>
                <div class="contact-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="9" width="30" height="22" rx="2"/><path d="M6 11L20 23L34 11"/></svg></div>
                    <a href="mailto:contato@limpecenter.com.br">contato@limpecenter.com.br</a>
                    <p>E-mail</p>
                </div>
                <div class="contact-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="20" cy="20" r="16"/><path d="M20 11V20L26 24"/></svg></div>
                    <p style="color:#142430;font-weight:500;">Seg. a Dom., 9h às 18h</p>
                    <p>Horário de atendimento</p>
                </div>
                <div class="contact-card reveal-item">
                    <div class="icon"><svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#1B3A6B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="30" height="30" rx="9"/><circle cx="20" cy="20" r="8"/><circle cx="29" cy="11" r="1.6"/></svg></div>
                    <a href="https://www.instagram.com/limpecenter" target="_blank" rel="noopener">@limpecenter</a>
                    <p>Instagram</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="wrap">
            <p style="margin:0;color:inherit;">Copyright &copy; 2026 LimpeCenter &#8211; CNPJ: 61.257.616/0001-37 <span class="footer-dot">&middot;</span> <span class="footer-credit">Produzido por Arrow Shot</span></p>
        </div>
    </footer>

    <a class="whatsapp-float" href="https://wa.me/5511976890633?text=Ol%C3%A1!%20Vim%20pelo%20site%20e%20quero%20um%20or%C3%A7amento%20de%20limpeza%20p%C3%B3s-obra." target="_blank" rel="noopener" aria-label="Fale no WhatsApp">
        <span class="whatsapp-float-ring"></span>
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.07L2 22l5.05-1.36A9.94 9.94 0 0 0 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm0 18c-1.66 0-3.2-.48-4.5-1.32l-.32-.2-3.02.82.8-2.94-.21-.32A7.94 7.94 0 0 1 4 12c0-4.42 3.58-8 8-8s8 3.58 8 8-3.58 8-8 8zm4.4-5.6c-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.44-1.34-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.7 2.6 4.12 3.64.58.25 1.03.4 1.38.51.58.18 1.11.16 1.53.1.47-.07 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/></svg>
    </a>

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

        (function () {
            var sections = document.querySelectorAll('.reveal-section');
            if (!('IntersectionObserver' in window)) {
                sections.forEach(function (el) { el.classList.add('in-view'); });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            sections.forEach(function (el) { observer.observe(el); });
        })();

        (function () {
            var statsBlock = document.querySelector('.about-stats');
            var counters = document.querySelectorAll('.stat-num');
            if (!statsBlock || !counters.length) return;

            function formatValue(value, target) {
                var rounded = Math.round(value);
                return target >= 1000 ? rounded.toLocaleString('pt-BR') : String(rounded);
            }

            function animateCounter(el) {
                var target = parseFloat(el.dataset.target);
                var duration = parseInt(el.dataset.duration, 10) || 1500;
                var startTime = null;

                function step(timestamp) {
                    if (startTime === null) startTime = timestamp;
                    var progress = Math.min((timestamp - startTime) / duration, 1);
                    el.textContent = formatValue(target * progress, target);
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = formatValue(target, target);
                    }
                }
                requestAnimationFrame(step);
            }

            if (!('IntersectionObserver' in window)) {
                counters.forEach(function (el) { el.textContent = formatValue(parseFloat(el.dataset.target), parseFloat(el.dataset.target)); });
                return;
            }
            var statsObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        counters.forEach(animateCounter);
                        statsObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 });
            statsObserver.observe(statsBlock);
        })();

        (function () {
            var toggle = document.getElementById('navbarToggle');
            var panel = document.getElementById('navbarRight');
            if (!toggle || !panel) return;

            function closeMenu() {
                panel.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
            toggle.addEventListener('click', function () {
                var isOpen = panel.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
            panel.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });
        })();

        (function () {
            var navLinks = document.querySelectorAll('.navbar-menu a');
            var sections = [];
            navLinks.forEach(function (link) {
                var id = link.getAttribute('href');
                if (id && id.charAt(0) === '#') {
                    var target = document.querySelector(id);
                    if (target) sections.push({ link: link, el: target });
                }
            });
            if (!sections.length || !('IntersectionObserver' in window)) return;

            var spyObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    var match = sections.find(function (s) { return s.el === entry.target; });
                    if (!match) return;
                    if (entry.isIntersecting) {
                        navLinks.forEach(function (l) { l.classList.remove('active'); });
                        match.link.classList.add('active');
                    }
                });
            }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });
            sections.forEach(function (s) { spyObserver.observe(s.el); });
        })();
    </script>
</body>
</html>
