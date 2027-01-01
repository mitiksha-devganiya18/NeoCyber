<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | Neo Cyber</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        /* =========================================================
           NEO CYBER - ABOUT PAGE
           COMPLETE STANDALONE CSS
           DARK + LIGHT MODE
        ========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {

            font-family: "Poppins", sans-serif;

            background:
                radial-gradient(
                    circle at 20% 20%,
                    rgba(139, 92, 246, 0.12),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 80% 70%,
                    rgba(0, 194, 255, 0.08),
                    transparent 30%
                ),
                #080612;

            color: #ffffff;

            min-height: 100vh;

            overflow-x: hidden;

            transition:
                background 0.4s ease,
                color 0.4s ease;
        }


        /* =========================================================
           VARIABLES
        ========================================================= */

        :root {

            --nc-purple: #8B5CF6;
            --nc-purple-dark: #6D28D9;

            --nc-cyan: #00C2FF;
            --nc-pink: #EC4899;

            --nc-green: #22C55E;

            --nc-dark: #080612;
            --nc-card: rgba(255, 255, 255, 0.055);
            --nc-border: rgba(255, 255, 255, 0.10);

            --nc-text: #ffffff;
            --nc-muted: #a8a4bb;

            --nc-shadow:
                0 20px 60px rgba(0, 0, 0, 0.35);
        }


        /* =========================================================
           LIGHT MODE
        ========================================================= */

        body.light-mode {

            --nc-dark: #f5f7fb;

            --nc-text: #171525;

            --nc-muted: #646477;

            --nc-card: rgba(255, 255, 255, 0.88);

            --nc-border: rgba(30, 20, 70, 0.10);

            background:
                radial-gradient(
                    circle at 10% 10%,
                    rgba(139, 92, 246, 0.10),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 70%,
                    rgba(0, 194, 255, 0.08),
                    transparent 30%
                ),
                #f5f7fb;

            color: var(--nc-text);
        }


        /* =========================================================
           NAVBAR
        ========================================================= */

        .nc-navbar {

            position: fixed;

            top: 0;
            left: 0;

            width: 100%;

            height: 76px;

            z-index: 1000;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 6%;

            background:
                rgba(8, 6, 18, 0.78);

            backdrop-filter: blur(18px);

            -webkit-backdrop-filter: blur(18px);

            border-bottom:
                1px solid rgba(255,255,255,0.08);

            transition: 0.3s ease;
        }


        body.light-mode .nc-navbar {

            background:
                rgba(255,255,255,0.85);

            border-bottom:
                1px solid rgba(20,20,60,0.08);
        }


        /* LOGO */

        .nc-logo {

            display: flex;

            align-items: center;

            gap: 12px;

            color: white;

            text-decoration: none;

            font-family: "Rajdhani", sans-serif;

            font-size: 27px;

            font-weight: 700;

            letter-spacing: 1px;
        }


        body.light-mode .nc-logo {

            color: #171525;
        }


        .nc-logo-icon {

            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    var(--nc-purple),
                    var(--nc-cyan)
                );

            box-shadow:
                0 0 25px rgba(139,92,246,0.45);

            color: white;
        }


        .nc-logo span {

            color: var(--nc-purple);
        }


        /* NAVIGATION */

        .nc-nav {

            display: flex;

            align-items: center;

            gap: 28px;
        }


        .nc-nav a {

            position: relative;

            text-decoration: none;

            color: #d6d2e2;

            font-size: 14px;

            font-weight: 500;

            transition: 0.3s ease;
        }


        body.light-mode .nc-nav a {

            color: #555267;
        }


        .nc-nav a:hover,
        .nc-nav a.active {

            color: var(--nc-cyan);
        }


        .nc-nav a::after {

            content: "";

            position: absolute;

            left: 0;

            bottom: -7px;

            width: 0;

            height: 2px;

            border-radius: 10px;

            background:
                linear-gradient(
                    90deg,
                    var(--nc-purple),
                    var(--nc-cyan)
                );

            transition: 0.3s ease;
        }


        .nc-nav a:hover::after,
        .nc-nav a.active::after {

            width: 100%;
        }


        /* NAV ACTIONS */

        .nc-actions {

            display: flex;

            align-items: center;

            gap: 12px;
        }


        .nc-theme-btn,
        .nc-menu-btn {

            width: 42px;
            height: 42px;

            border: 1px solid var(--nc-border);

            background: var(--nc-card);

            color: var(--nc-text);

            border-radius: 12px;

            cursor: pointer;

            display: flex;

            align-items: center;
            justify-content: center;

            transition: 0.3s ease;
        }


        .nc-theme-btn:hover,
        .nc-menu-btn:hover {

            color: var(--nc-cyan);

            border-color: var(--nc-purple);

            transform: translateY(-2px);
        }


        .nc-menu-btn {

            display: none;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .nc-sidebar {

            position: fixed;

            top: 0;
            right: -320px;

            width: 300px;

            height: 100vh;

            z-index: 2000;

            padding: 90px 25px 30px;

            background:
                rgba(10,8,25,0.97);

            backdrop-filter: blur(20px);

            border-left:
                1px solid rgba(139,92,246,0.25);

            box-shadow:
                -20px 0 60px rgba(0,0,0,0.4);

            transition: 0.4s ease;
        }


        .nc-sidebar.open {

            right: 0;
        }


        body.light-mode .nc-sidebar {

            background:
                rgba(255,255,255,0.97);

            border-left:
                1px solid rgba(139,92,246,0.18);
        }


        .nc-sidebar-close {

            position: absolute;

            top: 25px;
            right: 25px;

            width: 40px;
            height: 40px;

            border-radius: 10px;

            border: 1px solid var(--nc-border);

            background: var(--nc-card);

            color: var(--nc-text);

            cursor: pointer;

            font-size: 18px;
        }


        .nc-sidebar a {

            display: flex;

            align-items: center;

            gap: 14px;

            padding: 15px;

            margin-bottom: 8px;

            border-radius: 12px;

            text-decoration: none;

            color: #cfcbdc;

            font-size: 14px;

            transition: 0.3s ease;
        }


        body.light-mode .nc-sidebar a {

            color: #555267;
        }


        .nc-sidebar a i {

            width: 20px;

            color: var(--nc-purple);
        }


        .nc-sidebar a:hover,
        .nc-sidebar a.active {

            background:
                linear-gradient(
                    90deg,
                    rgba(139,92,246,0.15),
                    rgba(0,194,255,0.07)
                );

            color: var(--nc-cyan);

            transform: translateX(5px);
        }


        /* =========================================================
           ABOUT HERO
        ========================================================= */

        .nc-about-hero {

            position: relative;

            min-height: 620px;

            padding:
                170px 7% 110px;

            display: flex;

            align-items: center;

            overflow: hidden;
        }


        /* CYBER GRID */

        .nc-about-hero::before {

            content: "";

            position: absolute;

            inset: 0;

            background-image:
                linear-gradient(
                    rgba(139,92,246,0.06) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(139,92,246,0.06) 1px,
                    transparent 1px
                );

            background-size: 55px 55px;

            mask-image:
                linear-gradient(
                    to bottom,
                    black,
                    transparent
                );

            pointer-events: none;
        }


        /* PURPLE GLOW */

        .nc-about-glow-one {

            position: absolute;

            width: 420px;
            height: 420px;

            border-radius: 50%;

            background:
                rgba(139,92,246,0.18);

            filter: blur(100px);

            top: 70px;
            left: -150px;

            pointer-events: none;
        }


        /* CYAN GLOW */

        .nc-about-glow-two {

            position: absolute;

            width: 350px;
            height: 350px;

            border-radius: 50%;

            background:
                rgba(0,194,255,0.13);

            filter: blur(100px);

            right: -100px;
            bottom: 0;

            pointer-events: none;
        }


        .nc-about-hero-content {

            position: relative;

            z-index: 2;

            max-width: 850px;

            margin: auto;

            text-align: center;
        }


        .nc-about-badge {

            display: inline-flex;

            align-items: center;

            gap: 9px;

            padding: 9px 16px;

            border-radius: 30px;

            background:
                rgba(139,92,246,0.10);

            border:
                1px solid rgba(139,92,246,0.30);

            color: #bda8ff;

            font-size: 12px;

            font-weight: 600;

            letter-spacing: 1px;

            text-transform: uppercase;

            margin-bottom: 25px;
        }


        body.light-mode .nc-about-badge {

            color: var(--nc-purple-dark);

            background:
                rgba(139,92,246,0.08);
        }


        .nc-about-badge i {

            color: var(--nc-cyan);
        }


        .nc-about-hero h1 {

            font-family: "Rajdhani", sans-serif;

            font-size: clamp(48px, 7vw, 82px);

            line-height: 0.98;

            font-weight: 700;

            letter-spacing: -2px;

            margin-bottom: 25px;
        }


        .nc-about-hero h1 .purple {

            color: var(--nc-purple);
        }


        .nc-about-hero h1 .cyan {

            color: var(--nc-cyan);
        }


        .nc-about-hero p {

            max-width: 720px;

            margin: auto;

            color: var(--nc-muted);

            font-size: 17px;

            line-height: 1.9;
        }


        /* =========================================================
           SECTION COMMON
        ========================================================= */

        .nc-section {

            padding: 100px 7%;

            position: relative;
        }


        .nc-section-heading {

            max-width: 750px;

            margin: 0 auto 55px;

            text-align: center;
        }


        .nc-section-heading .small {

            color: var(--nc-cyan);

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 2px;

            font-weight: 700;

            display: block;

            margin-bottom: 12px;
        }


        .nc-section-heading h2 {

            font-family: "Rajdhani", sans-serif;

            font-size: clamp(35px, 5vw, 52px);

            line-height: 1.05;

            margin-bottom: 16px;
        }


        .nc-section-heading h2 span {

            color: var(--nc-purple);
        }


        .nc-section-heading p {

            color: var(--nc-muted);

            line-height: 1.8;

            font-size: 15px;
        }


        /* =========================================================
           WHO WE ARE
        ========================================================= */

        .nc-who {

            display: grid;

            grid-template-columns: 1.05fr 0.95fr;

            gap: 70px;

            align-items: center;

            max-width: 1200px;

            margin: auto;
        }


        .nc-who-text h2 {

            font-family: "Rajdhani", sans-serif;

            font-size: 48px;

            margin-bottom: 22px;
        }


        .nc-who-text h2 span {

            color: var(--nc-purple);
        }


        .nc-who-text p {

            color: var(--nc-muted);

            font-size: 15px;

            line-height: 1.9;

            margin-bottom: 17px;
        }


        .nc-check-list {

            list-style: none;

            margin-top: 25px;
        }


        .nc-check-list li {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 14px;

            color: var(--nc-text);

            font-size: 14px;
        }


        .nc-check-list i {

            width: 24px;
            height: 24px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background:
                rgba(34,197,94,0.12);

            color: var(--nc-green);

            font-size: 11px;
        }


        /* VISUAL CARD */

        .nc-who-visual {

            position: relative;

            min-height: 420px;

            border-radius: 28px;

            padding: 35px;

            background:
                linear-gradient(
                    145deg,
                    rgba(139,92,246,0.14),
                    rgba(0,194,255,0.06)
                );

            border:
                1px solid var(--nc-border);

            overflow: hidden;

            box-shadow: var(--nc-shadow);
        }


        .nc-who-visual::before {

            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            border-radius: 50%;

            background:
                rgba(139,92,246,0.18);

            filter: blur(60px);

            top: -70px;
            right: -50px;
        }


        .nc-terminal {

            position: relative;

            z-index: 2;

            border-radius: 18px;

            overflow: hidden;

            background: #0d0b18;

            border:
                1px solid rgba(255,255,255,0.08);

            box-shadow:
                0 25px 50px rgba(0,0,0,0.35);
        }


        body.light-mode .nc-terminal {

            background: #171525;
        }


        .nc-terminal-top {

            display: flex;

            align-items: center;

            gap: 7px;

            padding: 13px 16px;

            border-bottom:
                1px solid rgba(255,255,255,0.07);
        }


        .nc-terminal-dot {

            width: 9px;
            height: 9px;

            border-radius: 50%;

            background: #555;
        }


        .nc-terminal-dot.green {

            background: #22c55e;
        }


        .nc-terminal-body {

            padding: 30px;

            font-family: monospace;

            font-size: 14px;

            line-height: 2;
        }


        .nc-code-purple {

            color: #a78bfa;
        }


        .nc-code-cyan {

            color: #22d3ee;
        }


        .nc-code-green {

            color: #4ade80;
        }


        .nc-code-white {

            color: #f8fafc;
        }


        .nc-terminal-cursor {

            display: inline-block;

            width: 8px;

            height: 16px;

            background: var(--nc-cyan);

            vertical-align: middle;

            animation:
                ncBlink 1s infinite;
        }


        @keyframes ncBlink {

            0%, 45% {
                opacity: 1;
            }

            46%, 100% {
                opacity: 0;
            }
        }


        /* FLOATING BADGES */

        .nc-floating-card {

            position: absolute;

            z-index: 5;

            padding: 13px 17px;

            border-radius: 13px;

            background:
                rgba(20,17,35,0.92);

            border:
                1px solid rgba(139,92,246,0.30);

            box-shadow:
                0 15px 35px rgba(0,0,0,0.3);

            font-size: 12px;

            display: flex;

            align-items: center;

            gap: 9px;
        }


        body.light-mode .nc-floating-card {

            background: rgba(255,255,255,0.94);

            color: #171525;
        }


        .nc-floating-card i {

            color: var(--nc-cyan);
        }


        .nc-floating-one {

            top: 35px;
            right: -15px;
        }


        .nc-floating-two {

            bottom: 35px;
            left: -15px;
        }


        /* =========================================================
           STATISTICS
        ========================================================= */

        .nc-stats {

            max-width: 1200px;

            margin: 30px auto 0;

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;
        }


        .nc-stat {

            padding: 30px 20px;

            text-align: center;

            border-radius: 18px;

            background: var(--nc-card);

            border: 1px solid var(--nc-border);

            transition: 0.35s ease;
        }


        .nc-stat:hover {

            transform: translateY(-7px);

            border-color:
                rgba(139,92,246,0.35);

            box-shadow:
                0 15px 40px rgba(139,92,246,0.12);
        }


        .nc-stat i {

            color: var(--nc-purple);

            font-size: 25px;

            margin-bottom: 13px;
        }


        .nc-stat h3 {

            font-family: "Rajdhani", sans-serif;

            font-size: 38px;

            line-height: 1;

            margin-bottom: 8px;
        }


        .nc-stat p {

            color: var(--nc-muted);

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: 1px;
        }


        /* =========================================================
           SERVICES
        ========================================================= */

        .nc-services {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 22px;

            max-width: 1200px;

            margin: auto;
        }


        .nc-service {

            position: relative;

            padding: 32px;

            border-radius: 20px;

            background: var(--nc-card);

            border: 1px solid var(--nc-border);

            overflow: hidden;

            transition: 0.35s ease;
        }


        .nc-service::after {

            content: "";

            position: absolute;

            width: 100px;
            height: 100px;

            border-radius: 50%;

            background:
                rgba(139,92,246,0.10);

            filter: blur(35px);

            right: -30px;
            bottom: -30px;
        }


        .nc-service:hover {

            transform: translateY(-8px);

            border-color:
                rgba(139,92,246,0.35);

            box-shadow:
                0 20px 50px rgba(0,0,0,0.25);
        }


        .nc-service-icon {

            width: 55px;
            height: 55px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 15px;

            margin-bottom: 22px;

            background:
                linear-gradient(
                    135deg,
                    rgba(139,92,246,0.18),
                    rgba(0,194,255,0.08)
                );

            border:
                1px solid rgba(139,92,246,0.20);

            color: var(--nc-cyan);

            font-size: 20px;
        }


        .nc-service h3 {

            font-family: "Rajdhani", sans-serif;

            font-size: 24px;

            margin-bottom: 10px;
        }


        .nc-service p {

            color: var(--nc-muted);

            font-size: 13px;

            line-height: 1.8;
        }


        /* =========================================================
           MISSION / VISION
        ========================================================= */

        .nc-mission-wrapper {

            max-width: 1200px;

            margin: auto;

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 25px;
        }


        .nc-mission-card {

            padding: 40px;

            border-radius: 22px;

            background:
                linear-gradient(
                    145deg,
                    rgba(139,92,246,0.11),
                    rgba(255,255,255,0.03)
                );

            border:
                1px solid var(--nc-border);

            transition: 0.35s ease;
        }


        .nc-mission-card:nth-child(2) {

            background:
                linear-gradient(
                    145deg,
                    rgba(0,194,255,0.09),
                    rgba(255,255,255,0.03)
                );
        }


        .nc-mission-card:hover {

            transform: translateY(-7px);

            border-color:
                rgba(139,92,246,0.30);
        }


        .nc-mission-icon {

            width: 60px;
            height: 60px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 16px;

            background:
                rgba(139,92,246,0.13);

            color: var(--nc-purple);

            font-size: 24px;

            margin-bottom: 22px;
        }


        .nc-mission-card:nth-child(2)
        .nc-mission-icon {

            background:
                rgba(0,194,255,0.10);

            color: var(--nc-cyan);
        }


        .nc-mission-card h3 {

            font-family: "Rajdhani", sans-serif;

            font-size: 28px;

            margin-bottom: 13px;
        }


        .nc-mission-card p {

            color: var(--nc-muted);

            font-size: 14px;

            line-height: 1.9;
        }


        /* =========================================================
           WHY CHOOSE US
        ========================================================= */

        .nc-why {

            max-width: 1200px;

            margin: auto;

            display: grid;

            grid-template-columns: 0.9fr 1.1fr;

            gap: 70px;

            align-items: center;
        }


        .nc-why-image {

            min-height: 440px;

            border-radius: 25px;

            background:
                linear-gradient(
                    145deg,
                    rgba(139,92,246,0.16),
                    rgba(0,194,255,0.08)
                );

            border:
                1px solid var(--nc-border);

            display: flex;

            align-items: center;

            justify-content: center;

            position: relative;

            overflow: hidden;
        }


        .nc-why-circle {

            width: 240px;
            height: 240px;

            border-radius: 50%;

            border:
                1px solid rgba(139,92,246,0.35);

            display: flex;

            align-items: center;
            justify-content: center;

            background:
                radial-gradient(
                    circle,
                    rgba(139,92,246,0.18),
                    transparent 65%
                );

            box-shadow:
                0 0 80px rgba(139,92,246,0.20);
        }


        .nc-why-circle i {

            font-size: 90px;

            color: var(--nc-purple);

            filter:
                drop-shadow(
                    0 0 25px rgba(139,92,246,0.6)
                );
        }


        .nc-why-text h2 {

            font-family: "Rajdhani", sans-serif;

            font-size: 48px;

            margin-bottom: 20px;
        }


        .nc-why-text h2 span {

            color: var(--nc-cyan);
        }


        .nc-why-text > p {

            color: var(--nc-muted);

            font-size: 14px;

            line-height: 1.9;

            margin-bottom: 28px;
        }


        .nc-feature {

            display: flex;

            gap: 16px;

            margin-bottom: 22px;
        }


        .nc-feature-icon {

            flex-shrink: 0;

            width: 45px;
            height: 45px;

            border-radius: 12px;

            display: flex;

            align-items: center;
            justify-content: center;

            background:
                rgba(139,92,246,0.10);

            color: var(--nc-purple);

            border:
                1px solid rgba(139,92,246,0.16);
        }


        .nc-feature h4 {

            font-size: 15px;

            margin-bottom: 4px;
        }


        .nc-feature p {

            color: var(--nc-muted);

            font-size: 12px;

            line-height: 1.6;
        }


        /* =========================================================
           CTA
        ========================================================= */

        .nc-cta {

            max-width: 1200px;

            margin: auto;

            padding: 70px 50px;

            border-radius: 28px;

            position: relative;

            overflow: hidden;

            text-align: center;

            background:
                linear-gradient(
                    120deg,
                    rgba(139,92,246,0.18),
                    rgba(0,194,255,0.10)
                );

            border:
                1px solid rgba(139,92,246,0.25);
        }


        .nc-cta::before {

            content: "";

            position: absolute;

            width: 300px;
            height: 300px;

            border-radius: 50%;

            background:
                rgba(139,92,246,0.16);

            filter: blur(80px);

            top: -170px;
            left: -100px;
        }


        .nc-cta::after {

            content: "";

            position: absolute;

            width: 300px;
            height: 300px;

            border-radius: 50%;

            background:
                rgba(0,194,255,0.13);

            filter: blur(80px);

            right: -100px;
            bottom: -170px;
        }


        .nc-cta-content {

            position: relative;

            z-index: 2;
        }


        .nc-cta h2 {

            font-family: "Rajdhani", sans-serif;

            font-size: clamp(35px, 5vw, 55px);

            margin-bottom: 15px;
        }


        .nc-cta h2 span {

            color: var(--nc-purple);
        }


        .nc-cta p {

            max-width: 650px;

            margin: auto;

            color: var(--nc-muted);

            line-height: 1.8;

            font-size: 14px;

            margin-bottom: 30px;
        }


        .nc-cta-buttons {

            display: flex;

            justify-content: center;

            gap: 14px;

            flex-wrap: wrap;
        }


        .nc-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            padding: 13px 23px;

            border-radius: 12px;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;

            transition: 0.3s ease;
        }


        .nc-btn-primary {

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--nc-purple),
                    var(--nc-purple-dark)
                );

            box-shadow:
                0 10px 30px rgba(139,92,246,0.25);
        }


        .nc-btn-primary:hover {

            transform: translateY(-3px);

            box-shadow:
                0 15px 35px rgba(139,92,246,0.40);
        }


        .nc-btn-secondary {

            color: var(--nc-text);

            background: var(--nc-card);

            border:
                1px solid var(--nc-border);
        }


        .nc-btn-secondary:hover {

            transform: translateY(-3px);

            border-color: var(--nc-cyan);

            color: var(--nc-cyan);
        }


        /* =========================================================
           CONTACT MINI SECTION
        ========================================================= */

        .nc-contact-grid {

            max-width: 1000px;

            margin: 50px auto 0;

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;
        }


        .nc-contact-card {

            text-align: center;

            padding: 25px 18px;

            border-radius: 16px;

            background: var(--nc-card);

            border:
                1px solid var(--nc-border);
        }


        .nc-contact-card i {

            font-size: 22px;

            color: var(--nc-cyan);

            margin-bottom: 12px;
        }


        .nc-contact-card h4 {

            font-size: 14px;

            margin-bottom: 5px;
        }


        .nc-contact-card p {

            color: var(--nc-muted);

            font-size: 12px;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .nc-footer {

            margin-top: 50px;

            padding:
                60px 7% 25px;

            border-top:
                1px solid var(--nc-border);

            background:
                rgba(0,0,0,0.15);
        }


        body.light-mode .nc-footer {

            background:
                rgba(255,255,255,0.55);
        }


        .nc-footer-grid {

            max-width: 1200px;

            margin: auto;

            display: grid;

            grid-template-columns:
                1.4fr 1fr 1fr 1fr;

            gap: 45px;
        }


        .nc-footer-brand p {

            max-width: 330px;

            color: var(--nc-muted);

            font-size: 13px;

            line-height: 1.8;

            margin-top: 15px;
        }


        .nc-footer h4 {

            font-family: "Rajdhani", sans-serif;

            font-size: 18px;

            margin-bottom: 18px;
        }


        .nc-footer-links {

            display: flex;

            flex-direction: column;

            gap: 10px;
        }


        .nc-footer-links a {

            text-decoration: none;

            color: var(--nc-muted);

            font-size: 12px;

            transition: 0.3s ease;
        }


        .nc-footer-links a:hover {

            color: var(--nc-cyan);

            transform: translateX(3px);
        }


        .nc-socials {

            display: flex;

            gap: 10px;

            margin-top: 20px;
        }


        .nc-socials a {

            width: 36px;
            height: 36px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 10px;

            background: var(--nc-card);

            border:
                1px solid var(--nc-border);

            color: var(--nc-muted);

            text-decoration: none;

            transition: 0.3s ease;
        }


        .nc-socials a:hover {

            color: white;

            background:
                var(--nc-purple);

            border-color:
                var(--nc-purple);

            transform: translateY(-3px);
        }


        .nc-footer-bottom {

            max-width: 1200px;

            margin: 45px auto 0;

            padding-top: 20px;

            border-top:
                1px solid var(--nc-border);

            text-align: center;

            color: var(--nc-muted);

            font-size: 11px;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1000px) {

            .nc-nav {
                display: none;
            }

            .nc-menu-btn {
                display: flex;
            }

            .nc-who,
            .nc-why {
                grid-template-columns: 1fr;

                gap: 45px;
            }

            .nc-services {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .nc-stats {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .nc-footer-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 700px) {

            .nc-navbar {
                padding: 0 5%;
            }

            .nc-about-hero {
                min-height: 560px;

                padding:
                    145px 5% 80px;
            }

            .nc-about-hero h1 {
                font-size: 48px;
            }

            .nc-about-hero p {
                font-size: 14px;
            }

            .nc-section {
                padding:
                    75px 5%;
            }

            .nc-services,
            .nc-mission-wrapper,
            .nc-contact-grid {
                grid-template-columns: 1fr;
            }

            .nc-stats {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .nc-who-text h2,
            .nc-why-text h2 {
                font-size: 38px;
            }

            .nc-who-visual {
                min-height: 360px;

                padding: 20px;
            }

            .nc-floating-one {
                right: 5px;
            }

            .nc-floating-two {
                left: 5px;
            }

            .nc-cta {
                padding:
                    50px 25px;
            }

            .nc-footer-grid {
                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 450px) {

            .nc-logo {
                font-size: 22px;
            }

            .nc-logo-icon {
                width: 37px;
                height: 37px;
            }

            .nc-theme-btn,
            .nc-menu-btn {
                width: 38px;
                height: 38px;
            }

            .nc-stats {
                grid-template-columns: 1fr;
            }

            .nc-about-hero h1 {
                font-size: 42px;
            }

            .nc-terminal-body {
                padding: 20px;

                font-size: 11px;
            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     NAVBAR
========================================================= -->

<header class="nc-navbar">

    <a href="new_homepage.php" class="nc-logo">

        <div class="nc-logo-icon">
            <i class="fa-solid fa-bolt"></i>
        </div>

        NEO <span>CYBER</span>

    </a>


    <nav class="nc-nav">

        <a href="new_homepage.php">
            Home
        </a>

        <a href="book_computer.php">
            Book Computer
        </a>

        <a href="booking_history.php">
            My Bookings
        </a>

        <a href="about.php" class="active">
            About Us
        </a>

    </nav>


    <div class="nc-actions">

        <button
            type="button"
            class="nc-theme-btn"
            id="ncThemeButton"
            title="Toggle theme">

            <i class="fa-solid fa-moon"></i>

        </button>


        <button
            type="button"
            class="nc-menu-btn"
            id="ncMenuButton"
            title="Open menu">

            <i class="fa-solid fa-bars"></i>

        </button>

    </div>

</header>


<!-- =========================================================
     SIDEBAR
========================================================= -->

<aside class="nc-sidebar" id="ncSidebar">

    <button
        type="button"
        class="nc-sidebar-close"
        id="ncSidebarClose">

        <i class="fa-solid fa-xmark"></i>

    </button>


    <a href="new_homepage.php">

        <i class="fa-solid fa-house"></i>

        Home

    </a>


    <a href="book_computer.php">

        <i class="fa-solid fa-computer"></i>

        Book Computer

    </a>


    <a href="booking_history.php">

        <i class="fa-solid fa-calendar-check"></i>

        My Bookings

    </a>


    <a href="about.php" class="active">

        <i class="fa-solid fa-circle-info"></i>

        About Us

    </a>


    <a href="../ADMIN/admin_login.php">

        <i class="fa-solid fa-shield-halved"></i>

        Admin Login

    </a>

</aside>


<!-- =========================================================
     HERO
========================================================= -->

<section class="nc-about-hero">

    <div class="nc-about-glow-one"></div>

    <div class="nc-about-glow-two"></div>


    <div class="nc-about-hero-content">

        <div class="nc-about-badge">

            <i class="fa-solid fa-code"></i>

            About Neo Cyber

        </div>


        <h1>

            More Than Just
            <span class="purple">A Cyber</span>
            <span class="cyan">Cafe.</span>

        </h1>


        <p>

            Neo Cyber is a modern digital workspace designed for students,
            professionals and technology enthusiasts. We provide reliable
            computers, high-speed internet, comfortable workspaces and
            convenient computer booking services — all in one place.

        </p>

    </div>

</section>


<!-- =========================================================
     WHO WE ARE
========================================================= -->

<section class="nc-section">

    <div class="nc-who">


        <div class="nc-who-text">

            <div class="nc-section-heading"
                 style="text-align:left; margin:0 0 25px;">

                <span class="small">
                    Who We Are
                </span>

                <h2>
                    Built For The
                    <span>Digital Generation.</span>
                </h2>

            </div>


            <p>

                Neo Cyber was created to provide a professional,
                accessible and technology-focused environment where
                people can work, learn, browse and complete their
                digital tasks without worrying about unreliable
                equipment or internet connectivity.

            </p>


            <p>

                Whether you are a student preparing an assignment,
                a professional working on an important project,
                or someone who simply needs access to a computer,
                Neo Cyber is built to make your digital experience
                simple and convenient.

            </p>


            <ul class="nc-check-list">

                <li>
                    <i class="fa-solid fa-check"></i>
                    Reliable and well-maintained computers
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Fast and dependable internet connectivity
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Easy online computer booking
                </li>

                <li>
                    <i class="fa-solid fa-check"></i>
                    Comfortable digital workspace
                </li>

            </ul>

        </div>


        <!-- TERMINAL -->

        <div class="nc-who-visual">


            <div class="nc-floating-card nc-floating-one">

                <i class="fa-solid fa-wifi"></i>

                High Speed Network

            </div>


            <div class="nc-terminal">

                <div class="nc-terminal-top">

                    <span class="nc-terminal-dot green"></span>

                    <span class="nc-terminal-dot"></span>

                    <span class="nc-terminal-dot"></span>

                </div>


                <div class="nc-terminal-body">

                    <div>
                        <span class="nc-code-purple">
                            neo@cyber
                        </span>
                        <span class="nc-code-white">
                            :~$
                        </span>

                        <span class="nc-code-cyan">
                            welcome
                        </span>
                    </div>


                    <div>
                        <span class="nc-code-green">
                            ✓
                        </span>

                        System Ready
                    </div>


                    <div>
                        <span class="nc-code-green">
                            ✓
                        </span>

                        Computers Available
                    </div>


                    <div>
                        <span class="nc-code-green">
                            ✓
                        </span>

                        Network Connected
                    </div>


                    <div>
                        <span class="nc-code-green">
                            ✓
                        </span>

                        Booking System Online
                    </div>


                    <br>


                    <div>

                        <span class="nc-code-purple">
                            neo@cyber
                        </span>

                        <span class="nc-code-white">
                            :~$
                        </span>

                        <span class="nc-code-cyan">
                            start_your_session
                        </span>

                    </div>


                    <div>

                        <span class="nc-code-green">
                            →
                        </span>

                        Your digital workspace is ready.

                    </div>


                    <div>

                        <span class="nc-code-purple">
                            neo@cyber
                        </span>

                        <span class="nc-code-white">
                            :~$
                        </span>

                        <span class="nc-terminal-cursor"></span>

                    </div>

                </div>

            </div>


            <div class="nc-floating-card nc-floating-two">

                <i class="fa-solid fa-shield-halved"></i>

                Secure Workspace

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     STATS
========================================================= -->

<section class="nc-section"
         style="padding-top:20px;">

    <div class="nc-stats">


        <div class="nc-stat">

            <i class="fa-solid fa-desktop"></i>

            <h3>25+</h3>

            <p>Computers</p>

        </div>


        <div class="nc-stat">

            <i class="fa-solid fa-users"></i>

            <h3>500+</h3>

            <p>Customers</p>

        </div>


        <div class="nc-stat">

            <i class="fa-solid fa-clock"></i>

            <h3>24/7</h3>

            <p>Digital Access</p>

        </div>


        <div class="nc-stat">

            <i class="fa-solid fa-star"></i>

            <h3>100%</h3>

            <p>Commitment</p>

        </div>


    </div>

</section>


<!-- =========================================================
     SERVICES
========================================================= -->

<section class="nc-section">

    <div class="nc-section-heading">

        <span class="small">
            What We Offer
        </span>

        <h2>
            Everything You Need
            <span>To Stay Connected.</span>
        </h2>

        <p>

            From computer access to reliable internet,
            Neo Cyber provides the essential digital services
            you need for work, study and everyday tasks.

        </p>

    </div>


    <div class="nc-services">


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-computer"></i>
            </div>

            <h3>
                Computer Access
            </h3>

            <p>

                Access reliable, well-maintained computers
                suitable for browsing, assignments,
                programming, office work and other digital tasks.

            </p>

        </div>


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-wifi"></i>
            </div>

            <h3>
                High-Speed Internet
            </h3>

            <p>

                Stay connected with dependable internet
                connectivity designed to support browsing,
                research, downloads and online work.

            </p>

        </div>


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>

            <h3>
                Easy Booking
            </h3>

            <p>

                Reserve a computer before arriving using
                our convenient online booking system and
                save valuable time.

            </p>

        </div>


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-code"></i>
            </div>

            <h3>
                Programming Workspace
            </h3>

            <p>

                A practical environment for students and
                developers working on coding assignments,
                projects and technical tasks.

            </p>

        </div>


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-file-lines"></i>
            </div>

            <h3>
                Digital Work
            </h3>

            <p>

                Complete documents, forms, applications,
                research and other computer-based work
                comfortably.

            </p>

        </div>


        <div class="nc-service">

            <div class="nc-service-icon">
                <i class="fa-solid fa-headset"></i>
            </div>

            <h3>
                Customer Support
            </h3>

            <p>

                Our friendly environment makes it easier
                to get assistance whenever you need help
                with your digital session.

            </p>

        </div>


    </div>

</section>


<!-- =========================================================
     MISSION & VISION
========================================================= -->

<section class="nc-section">

    <div class="nc-section-heading">

        <span class="small">
            Our Purpose
        </span>

        <h2>
            What Drives
            <span>Neo Cyber.</span>
        </h2>

    </div>


    <div class="nc-mission-wrapper">


        <div class="nc-mission-card">

            <div class="nc-mission-icon">

                <i class="fa-solid fa-bullseye"></i>

            </div>


            <h3>
                Our Mission
            </h3>


            <p>

                Our mission is to provide an affordable,
                reliable and comfortable digital environment
                where everyone can access the technology
                they need. We aim to make computer access
                simple, efficient and convenient for students,
                professionals and the local community.

            </p>

        </div>


        <div class="nc-mission-card">

            <div class="nc-mission-icon">

                <i class="fa-solid fa-eye"></i>

            </div>


            <h3>
                Our Vision
            </h3>


            <p>

                Our vision is to become a trusted modern
                cyber cafe where technology, convenience
                and customer experience come together.
                We want Neo Cyber to be a place where
                people can confidently work, learn,
                create and stay connected.

            </p>

        </div>


    </div>

</section>


<!-- =========================================================
     WHY CHOOSE US
========================================================= -->

<section class="nc-section">

    <div class="nc-why">


        <div class="nc-why-image">

            <div class="nc-why-circle">

                <i class="fa-solid fa-microchip"></i>

            </div>

        </div>


        <div class="nc-why-text">

            <span class="nc-section-heading small"
                  style="text-align:left; margin:0 0 12px;">

                Why Neo Cyber?

            </span>


            <h2>

                A Better Way To
                <span>Go Digital.</span>

            </h2>


            <p>

                We focus on creating a smooth experience
                from the moment you book a computer to the
                moment your session ends.

            </p>


            <div class="nc-feature">

                <div class="nc-feature-icon">

                    <i class="fa-solid fa-bolt"></i>

                </div>


                <div>

                    <h4>
                        Fast & Reliable
                    </h4>

                    <p>
                        Dependable computers and internet
                        for everyday digital tasks.
                    </p>

                </div>

            </div>


            <div class="nc-feature">

                <div class="nc-feature-icon">

                    <i class="fa-solid fa-calendar"></i>

                </div>


                <div>

                    <h4>
                        Convenient Booking
                    </h4>

                    <p>
                        Check availability and reserve your
                        preferred computer before your visit.
                    </p>

                </div>

            </div>


            <div class="nc-feature">

                <div class="nc-feature-icon">

                    <i class="fa-solid fa-user-shield"></i>

                </div>


                <div>

                    <h4>
                        Secure Environment
                    </h4>

                    <p>
                        A clean and organized workspace
                        designed with user convenience in mind.
                    </p>

                </div>

            </div>


            <div class="nc-feature">

                <div class="nc-feature-icon">

                    <i class="fa-solid fa-heart"></i>

                </div>


                <div>

                    <h4>
                        Customer Focused
                    </h4>

                    <p>
                        We aim to make every digital session
                        comfortable and hassle-free.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     CTA
========================================================= -->

<section class="nc-section">

    <div class="nc-cta">

        <div class="nc-cta-content">

            <h2>

                Ready To Start Your
                <span>Digital Session?</span>

            </h2>


            <p>

                Book a computer today and experience a
                reliable, comfortable and convenient digital
                workspace at Neo Cyber.

            </p>


            <div class="nc-cta-buttons">


                <a
                    href="book_computer.php"
                    class="nc-btn nc-btn-primary">

                    <i class="fa-solid fa-calendar-check"></i>

                    Book A Computer

                </a>


                <a
                    href="new_homepage.php"
                    class="nc-btn nc-btn-secondary">

                    <i class="fa-solid fa-house"></i>

                    Back To Home

                </a>


            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     CONTACT
========================================================= -->

<section class="nc-section"
         style="padding-top:20px;">

    <div class="nc-section-heading">

        <span class="small">
            Stay Connected
        </span>

        <h2>
            We're Here
            <span>For You.</span>
        </h2>

        <p>

            Have a question or need assistance?
            Reach out to Neo Cyber and we'll be happy
            to help.

        </p>

    </div>


    <div class="nc-contact-grid">


        <div class="nc-contact-card">

            <i class="fa-solid fa-location-dot"></i>

            <h4>
                Location
            </h4>

            <p>
                Your Local Digital Workspace
            </p>

        </div>


        <div class="nc-contact-card">

            <i class="fa-solid fa-phone"></i>

            <h4>
                Phone
            </h4>

            <p>
                Contact Neo Cyber
            </p>

        </div>


        <div class="nc-contact-card">

            <i class="fa-solid fa-envelope"></i>

            <h4>
                Email
            </h4>

            <p>
                support@neocyber.com
            </p>

        </div>


    </div>

</section>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="nc-footer">


    <div class="nc-footer-grid">


        <div class="nc-footer-brand">

            <a href="new_homepage.php"
               class="nc-logo">

                <div class="nc-logo-icon">

                    <i class="fa-solid fa-bolt"></i>

                </div>

                NEO <span>CYBER</span>

            </a>


            <p>

                Your modern digital workspace for
                reliable computers, high-speed internet
                and convenient computer booking.

            </p>


            <div class="nc-socials">

                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>

            </div>

        </div>


        <div>

            <h4>
                Navigation
            </h4>

            <div class="nc-footer-links">

                <a href="new_homepage.php">
                    Home
                </a>

                <a href="book_computer.php">
                    Book Computer
                </a>

                <a href="booking_history.php">
                    My Bookings
                </a>

                <a href="about.php">
                    About Us
                </a>

            </div>

        </div>


        <div>

            <h4>
                Services
            </h4>

            <div class="nc-footer-links">

                <a href="book_computer.php">
                    Computer Access
                </a>

                <a href="book_computer.php">
                    Online Booking
                </a>

                <a href="#">
                    Internet Access
                </a>

                <a href="#">
                    Digital Workspace
                </a>

            </div>

        </div>


        <div>

            <h4>
                Account
            </h4>

            <div class="nc-footer-links">

                <a href="booking_history.php">
                    My Bookings
                </a>

                <a href="notification.php">
                    Notifications
                </a>

                <a href="../ADMIN/admin_login.php">
                    Admin Login
                </a>

            </div>

        </div>


    </div>


    <div class="nc-footer-bottom">

        © <?php echo date("Y"); ?> Neo Cyber.
        All Rights Reserved.

    </div>


</footer>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

    /* =========================================================
       THEME
    ========================================================= */

    const themeButton =
        document.getElementById("ncThemeButton");

    const themeIcon =
        themeButton.querySelector("i");


    function applyTheme(mode) {

        if (mode === "light") {

            document.body.classList.add("light-mode");

            themeIcon.className =
                "fa-solid fa-sun";

        } else {

            document.body.classList.remove("light-mode");

            themeIcon.className =
                "fa-solid fa-moon";
        }
    }


    const savedTheme =
        localStorage.getItem("neoCyberTheme");


    if (savedTheme) {

        applyTheme(savedTheme);

    } else {

        applyTheme("dark");

    }


    themeButton.addEventListener("click", function () {

        const isLight =
            document.body.classList.contains("light-mode");


        if (isLight) {

            applyTheme("dark");

            localStorage.setItem(
                "neoCyberTheme",
                "dark"
            );

        } else {

            applyTheme("light");

            localStorage.setItem(
                "neoCyberTheme",
                "light"
            );

        }

    });


    /* =========================================================
       MOBILE SIDEBAR
    ========================================================= */

    const menuButton =
        document.getElementById("ncMenuButton");

    const sidebar =
        document.getElementById("ncSidebar");

    const sidebarClose =
        document.getElementById("ncSidebarClose");


    menuButton.addEventListener("click", function () {

        sidebar.classList.add("open");

    });


    sidebarClose.addEventListener("click", function () {

        sidebar.classList.remove("open");

    });


    /* Close sidebar after clicking a link */

    const sidebarLinks =
        sidebar.querySelectorAll("a");


    sidebarLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            sidebar.classList.remove("open");

        });

    });


</script>


</body>

</html>