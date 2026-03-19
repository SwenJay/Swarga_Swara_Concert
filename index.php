<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swarga Swara Concert - Online Ticketing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Enhanced Navbar */
        .navbar {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.95) 0%, rgba(26, 26, 46, 0.95) 100%) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Enhanced Hero Section */
        .hero-section {
            background: linear-gradient(135deg,
                    rgba(102, 126, 234, 0.9) 0%,
                    rgba(118, 75, 162, 0.9) 50%,
                    rgba(255, 94, 77, 0.9) 100%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="g"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="150" fill="url(%23g)"/><circle cx="800" cy="300" r="100" fill="url(%23g)"/><circle cx="400" cy="700" r="120" fill="url(%23g)"/><circle cx="900" cy="800" r="80" fill="url(%23g)"/></svg>');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            padding: 8rem 0 6rem;
            margin-top: 76px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 50px 50px, 80px 80px;
            animation: sparkle 20s linear infinite;
        }

        @keyframes sparkle {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }

            100% {
                transform: translate(-50px, -50px) rotate(360deg);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-family: 'Orbitron', monospace;
            font-weight: 900;
            font-size: 4rem;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            animation: heroGlow 3s ease-in-out infinite alternate;
            margin-bottom: 1.5rem;
        }

        @keyframes heroGlow {
            0% {
                text-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            }

            100% {
                text-shadow: 0 0 50px rgba(255, 255, 255, 0.8), 0 0 80px rgba(102, 126, 234, 0.6);
            }
        }

        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #ffd700;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Enhanced Container */
        .main-container {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            padding: 4rem 0;
            position: relative;
        }

        .main-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 30% 40%, rgba(102, 126, 234, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(118, 75, 162, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Enhanced Section Title */
        .section-title {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(45deg, #667eea, #764ba2, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        /* Enhanced Step Cards with Advanced Scroll Animations */
        .step-card {
            background: linear-gradient(145deg,
                    rgba(255, 255, 255, 0.1) 0%,
                    rgba(255, 255, 255, 0.05) 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(20px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .step-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.1),
                    transparent);
            transition: left 0.6s ease;
        }

        .step-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            border-color: rgba(102, 126, 234, 0.5);
        }

        .step-card:hover::before {
            left: 100%;
        }

        .step-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            position: relative;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .step-card .card-title {
            font-weight: 600;
            font-size: 1.4rem;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        .step-card .card-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            line-height: 1.6;
        }

        .step-card ul {
            color: rgba(255, 255, 255, 0.8);
            margin-top: 1rem;
        }

        .step-card ul li {
            margin-bottom: 0.5rem;
            position: relative;
            padding-left: 1rem;
        }

        .step-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #ffd700;
            font-weight: bold;
        }

        /* Enhanced CTA Section */
        .cta-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(118, 75, 162, 0.2) 100%);
            border-radius: 25px;
            padding: 3rem 2rem;
            margin-top: 4rem;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .whatsapp-btn {
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
            border: none;
            padding: 1.2rem 3rem;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 15px 35px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
            text-decoration: none;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
        }

        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(37, 211, 102, 0.6);
            color: white;
        }

        .whatsapp-btn i {
            font-size: 1.5rem;
        }

        /* Contact Info Enhancement */
        .contact-info {
            background: linear-gradient(145deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 193, 7, 0.1) 100%);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid rgba(255, 215, 0, 0.3);
            text-align: center;
        }

        .contact-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffd700;
            margin-bottom: 0.5rem;
        }

        .contact-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
        }

        /* Enhanced Progress Indicator with Animation */
        .progress-indicator {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 3rem 0;
            gap: 1rem;
        }

        .progress-line {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
            opacity: 0.6;
            position: relative;
            overflow: hidden;
        }

        .progress-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
            animation: progressShine 2s ease-in-out infinite;
        }

        @keyframes progressShine {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        .progress-dot {
            width: 12px;
            height: 12px;
            background: #ffd700;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            animation: dotPulse 2s ease-in-out infinite;
        }

        @keyframes dotPulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
            }

            50% {
                transform: scale(1.2);
                box-shadow: 0 0 30px rgba(255, 215, 0, 0.9);
            }
        }

        /* Advanced Scroll Animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .scroll-animate.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Specific animations for different elements */
        .animate-slide-up {
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.8s ease-out;
        }

        .animate-slide-up.visible {
            transform: translateY(0);
            opacity: 1;
        }

        .animate-slide-left {
            transform: translateX(-80px);
            opacity: 0;
            transition: all 0.8s ease-out;
        }

        .animate-slide-left.visible {
            transform: translateX(0);
            opacity: 1;
        }

        .animate-slide-right {
            transform: translateX(80px);
            opacity: 0;
            transition: all 0.8s ease-out;
        }

        .animate-slide-right.visible {
            transform: translateX(0);
            opacity: 1;
        }

        .animate-fade-in {
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.8s ease-out;
        }

        .animate-fade-in.visible {
            opacity: 1;
            transform: scale(1);
        }

        .animate-bounce-in {
            opacity: 0;
            transform: scale(0.3) rotateZ(45deg);
            transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .animate-bounce-in.visible {
            opacity: 1;
            transform: scale(1) rotateZ(0deg);
        }

        /* Staggered animation delays */
        .animate-delay-1 {
            transition-delay: 0.1s;
        }

        .animate-delay-2 {
            transition-delay: 0.2s;
        }

        .animate-delay-3 {
            transition-delay: 0.3s;
        }

        .animate-delay-4 {
            transition-delay: 0.4s;
        }

        .animate-delay-5 {
            transition-delay: 0.5s;
        }

        /* Enhanced step card animations */
        .step-card-1 {
            transform: translateX(-100px) rotateY(-15deg);
            opacity: 0;
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .step-card-1.visible {
            transform: translateX(0) rotateY(0deg);
            opacity: 1;
        }

        .step-card-2 {
            transform: translateX(100px) rotateY(15deg);
            opacity: 0;
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transition-delay: 0.2s;
        }

        .step-card-2.visible {
            transform: translateX(0) rotateY(0deg);
            opacity: 1;
        }

        .step-card-3 {
            transform: translateX(-100px) rotateY(-15deg);
            opacity: 0;
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transition-delay: 0.4s;
        }

        .step-card-3.visible {
            transform: translateX(0) rotateY(0deg);
            opacity: 1;
        }

        .step-card-4 {
            transform: translateX(100px) rotateY(15deg);
            opacity: 0;
            transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transition-delay: 0.6s;
        }

        .step-card-4.visible {
            transform: translateX(0) rotateY(0deg);
            opacity: 1;
        }

        /* Progress indicator animation */
        .progress-indicator-animate {
            opacity: 0;
            transform: scale(0.8);
            transition: all 1s ease-out;
        }

        .progress-indicator-animate.visible {
            opacity: 1;
            transform: scale(1);
        }

        .progress-indicator-animate.visible .progress-dot {
            animation-delay: 0.2s;
        }

        .progress-indicator-animate.visible .progress-line {
            animation-delay: 0.4s;
        }

        /* Enhanced floating animation for hero stats */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .floating-delay-1 {
            animation-delay: 0.5s;
        }

        .floating-delay-2 {
            animation-delay: 1s;
        }

        .floating-delay-3 {
            animation-delay: 1.5s;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-stats {
                flex-direction: column;
                gap: 1rem;
            }

            .step-number {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            /* Simplified mobile animations */
            .step-card-1,
            .step-card-2,
            .step-card-3,
            .step-card-4 {
                transform: translateY(50px);
                opacity: 0;
                transition: all 0.6s ease-out;
            }

            .step-card-1.visible,
            .step-card-2.visible,
            .step-card-3.visible,
            .step-card-4.visible {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Professional Footer Styles */
        .footer {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            padding: 4rem 0 2rem;
            position: relative;
            z-index: 2;
        }

        .footer-brand {
            margin-bottom: 2rem;
        }

        .footer-logo {
            font-family: 'Orbitron', monospace;
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(45deg, #667eea, #764ba2, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            max-width: 300px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .social-link:hover {
            transform: translateY(-3px);
            color: #ffffff;
            border-color: rgba(102, 126, 234, 0.5);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .social-link.whatsapp:hover {
            border-color: rgba(37, 211, 102, 0.5);
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
        }

        .footer-section {
            margin-bottom: 2rem;
        }

        .footer-title {
            font-weight: 600;
            font-size: 1.2rem;
            color: #ffffff;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 1px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 1rem;
        }

        .footer-links a::before {
            content: '→';
            position: absolute;
            left: 0;
            opacity: 0;
            transition: all 0.3s ease;
            color: #ffd700;
        }

        .footer-links a:hover {
            color: #ffffff;
            padding-left: 1.5rem;
        }

        .footer-links a:hover::before {
            opacity: 1;
        }

        .event-info .info-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }

        .event-info .info-item i {
            color: #ffd700;
            width: 18px;
            text-align: center;
        }

        .contact-info-footer .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.2rem;
        }

        .contact-info-footer .contact-item i {
            color: #667eea;
            width: 20px;
            text-align: center;
            margin-top: 0.2rem;
        }

        .contact-info-footer .contact-item div {
            display: flex;
            flex-direction: column;
        }

        .contact-info-footer .contact-item strong {
            color: #ffffff;
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }

        .contact-info-footer .contact-item span {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .copyright {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            margin: 0;
        }

        .footer-bottom-links {
            display: flex;
            gap: 2rem;
            justify-content: flex-end;
        }

        .footer-bottom-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .footer-bottom-links a:hover {
            color: #ffffff;
        }

        /* Footer Background Elements */
        .footer-bg-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            z-index: 1;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            animation: floatCircle 20s ease-in-out infinite;
        }

        .bg-circle-1 {
            width: 300px;
            height: 300px;
            top: 20%;
            left: -150px;
            animation-delay: 0s;
        }

        .bg-circle-2 {
            width: 200px;
            height: 200px;
            top: 60%;
            right: -100px;
            animation-delay: 7s;
        }

        .bg-circle-3 {
            width: 250px;
            height: 250px;
            bottom: 20%;
            left: 50%;
            transform: translateX(-50%);
            animation-delay: 14s;
        }

        @keyframes floatCircle {

            0%,
            100% {
                transform: translateY(0px) scale(1);
            }

            33% {
                transform: translateY(-30px) scale(1.1);
            }

            66% {
                transform: translateY(20px) scale(0.9);
            }
        }

        /* Responsive Footer */
        @media (max-width: 768px) {
            .footer-content {
                padding: 3rem 0 1.5rem;
            }

            .footer-logo {
                font-size: 1.5rem;
            }

            .social-links {
                justify-content: center;
            }

            .footer-bottom-links {
                justify-content: center;
                margin-top: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .footer-bottom .row {
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-music me-2"></i>Swarga Swara Concert
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="download.php">
                        <i class="fas fa-download me-1"></i>Download Ticket
                    </a>
                    <a class="nav-link" href="admin/login.php">
                        <i class="fas fa-user-shield me-1"></i>Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container hero-content">
            <div class="text-center">
                <h1 class="hero-title floating">Swarga Swara Concert 2025</h1>
                <p class="hero-subtitle">Experience the divine harmony of celestial music</p>
                <div class="hero-stats">
                    <div class="stat-item fade-in">
                        <div class="stat-number">Aug 10</div>
                        <div class="stat-label">Concert Date</div>
                    </div>
                    <div class="stat-item fade-in">
                        <div class="stat-number">LKR 300</div>
                        <div class="stat-label">Ticket Price</div>
                    </div>
                    <div class="stat-item fade-in">
                        <div class="stat-number">6:30 PM</div>
                        <div class="stat-label">Start Time</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="section-title fade-in">How to Get Your Online Ticket</h2>

                    <div class="progress-indicator fade-in">
                        <div class="progress-dot"></div>
                        <div class="progress-line"></div>
                        <div class="progress-dot"></div>
                        <div class="progress-line"></div>
                        <div class="progress-dot"></div>
                        <div class="progress-line"></div>
                        <div class="progress-dot"></div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="card step-card fade-in">
                                <div class="card-body text-center p-4">
                                    <div class="step-number">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <h5 class="card-title">Call Us</h5>
                                    <p class="card-text">Contact us to get bank account details for secure payment processing.</p>
                                    <div class="contact-info">
                                        <div class="contact-number">+94 774973907</div>
                                        <div class="contact-label">Available 24/7</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="card step-card fade-in">
                                <div class="card-body text-center p-4">
                                    <div class="step-number">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <h5 class="card-title">Make Payment</h5>
                                    <p class="card-text">Deposit payment to the provided bank account and keep the deposit slip safe.</p>
                                    <div class="mt-3">
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            Keep your deposit slip for verification
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="card step-card fade-in">
                                <div class="card-body text-center p-4">
                                    <div class="step-number">
                                        <i class="fab fa-whatsapp"></i>
                                    </div>
                                    <h5 class="card-title">Send Details</h5>
                                    <p class="card-text">Send the following via WhatsApp:</p>
                                    <ul class="list-unstyled text-start mt-3">
                                        <li>Full Name</li>
                                        <li>WhatsApp Number</li>
                                        <li>Number of Tickets</li>
                                        <li>Clear image of deposit slip</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 mb-4">
                            <div class="card step-card fade-in">
                                <div class="card-body text-center p-4">
                                    <div class="step-number">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <h5 class="card-title">Download Ticket</h5>
                                    <p class="card-text">Once verified, you'll receive your unique ticket number to download your e-ticket.</p>
                                    <div class="mt-3">
                                        <small class="text-success">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Instant digital delivery
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cta-section fade-in">
                        <h3 class="mb-4">Ready to Get Your Tickets?</h3>
                        <p class="mb-4">Contact us now via WhatsApp to start your ticket booking process</p>
                        <a href="https://wa.me/94774973907" class="whatsapp-btn" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                            Contact via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Professional Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container">
                <div class="row">
                    <!-- Brand Section -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="footer-brand">
                            <h3 class="footer-logo">
                                <i class="fas fa-music me-2"></i>
                                Swarga Swara Concert
                            </h3>
                            <p class="footer-description">
                                Experience the divine harmony of celestial music. Join us for an unforgettable evening of spiritual melodies and soul-stirring performances.
                            </p>
                            <div class="social-links">
                                <a href="#" class="social-link">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-link">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="social-link">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="https://wa.me/94774973907" class="social-link whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="footer-title">Quick Links</h5>
                            <ul class="footer-links">
                                <li><a href="#home">Home</a></li>
                                <li><a href="#tickets">Get Tickets</a></li>
                                <li><a href="download.php">Download Ticket</a></li>
                                <li><a href="#about">About Event</a></li>
                                <li><a href="#contact">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Event Info -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="footer-title">Event Details</h5>
                            <div class="event-info">
                                <div class="info-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>August 10, 2025</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock"></i>
                                    <span>6:30 PM Onwards</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Calvary Centre, AO G JA-ELA</span>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-ticket-alt"></i>
                                    <span>LKR 300 per ticket</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="footer-section">
                            <h5 class="footer-title">Contact Information</h5>
                            <div class="contact-info-footer">
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <div>
                                        <strong>Phone</strong>
                                        <span>+94 774973907</span>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <strong>Email</strong>
                                        <span>info@swargaswara.lk</span>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fab fa-whatsapp"></i>
                                    <div>
                                        <strong>WhatsApp</strong>
                                        <span>+94 774973907</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span class="copyright">
                                &copy; 2025 Swarga Swara Concert. All rights reserved. | Designed and Developed by Suwen Jayathunga | Web-Developer | +94 74 308 3755
                            </span>
                        </div>
                        <div class="col-md-6">
                            <div class="footer-bottom-links">
                                <a href="#privacy">Privacy Policy</a>
                                <a href="#terms">Terms & Conditions</a>
                                <a href="admin/login.php">Admin Portal</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Background Elements -->
        <div class="footer-bg-elements">
            <div class="bg-circle bg-circle-1"></div>
            <div class="bg-circle bg-circle-2"></div>
            <div class="bg-circle bg-circle-3"></div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'linear-gradient(135deg, rgba(0,0,0,0.98) 0%, rgba(26,26,46,0.98) 100%)';
                navbar.style.boxShadow = '0 8px 32px rgba(0,0,0,0.5)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, rgba(0,0,0,0.95) 0%, rgba(26,26,46,0.95) 100%)';
                navbar.style.boxShadow = '0 8px 32px rgba(0,0,0,0.3)';
            }
        });

        // Add loading animation
        window.addEventListener('load', () => {
            document.querySelectorAll('.fade-in').forEach((el, index) => {
                setTimeout(() => {
                    el.classList.add('visible');
                }, index * 100);
            });
        });
    </script>
</body>

</html>