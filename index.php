<?php
// Database Connection & Settings
require_once __DIR__ . '/config.php';

$appSettings = getAppSettings();
$companyName = $appSettings['company_name'];
$eventName   = $appSettings['event_name'];
$logoUrl     = getLogoUrl($appSettings);
$fullTitle   = getFullEventTitle($appSettings);

$query = "SELECT * FROM employee_awards ORDER BY id ASC";
$result = $conn->query($query);
$employees = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #060609;
            --gold: #d4af37;
            --gold-bright: #f7e191;
            --gold-deep: #9c781a;
            --gold-soft: rgba(212, 175, 55, 0.14);
            --gold-border: rgba(212, 175, 55, 0.34);
            --text-primary: #faf6ec;
            --text-muted: #9f9886;
            --danger: #e05252;
            --header-h: 76px;
            --dock-h: 92px;
            --card-w: 220px;
            --card-h: 300px;
            --card-gap: 20px;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            background: var(--bg-base);
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Evolved Black & Champagne Gold "Udaan" Gala Backdrop */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 68% 48% at 50% 48%, rgba(212, 175, 55, 0.16) 0%, rgba(212, 175, 55, 0.04) 40%, transparent 72%),
                radial-gradient(circle at 14% 16%, rgba(247, 225, 145, 0.08) 0%, transparent 36%),
                radial-gradient(circle at 86% 84%, rgba(166, 124, 24, 0.1) 0%, transparent 40%),
                linear-gradient(180deg, #0b0b12 0%, #050507 100%);
            pointer-events: none;
            z-index: 0;
        }

        /* Subtle upward golden light rays ("Udaan" = Soaring/Flight) */
        .udaan-beams {
            position: fixed;
            inset: 0;
            background:
                conic-gradient(from 195deg at 50% 110%,
                    transparent 0deg,
                    rgba(212, 175, 55, 0.045) 14deg,
                    transparent 28deg,
                    rgba(247, 225, 145, 0.035) 42deg,
                    transparent 58deg,
                    rgba(212, 175, 55, 0.04) 75deg,
                    transparent 90deg);
            pointer-events: none;
            z-index: 0;
            opacity: 0.85;
        }

        #sparksCanvas {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        /* Header */
        .app-header {
            position: relative;
            z-index: 30;
            height: var(--header-h);
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            padding: 0 28px;
            background: rgba(8, 8, 12, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .brand-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.45));
        }

        .brand-center {
            text-align: center;
        }

        .brand-eyebrow {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--gold-bright);
            opacity: 0.85;
            font-weight: 500;
            margin-bottom: 1px;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.15rem, 2.2vw, 1.65rem);
            font-weight: 800;
            margin: 0;
            letter-spacing: 1px;
            background: linear-gradient(120deg, #fff6d9 0%, var(--gold) 48%, var(--gold-bright) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            white-space: nowrap;
        }

        .progress-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--gold-soft);
            border: 1px solid var(--gold-border);
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--gold-bright);
            white-space: nowrap;
        }

        .progress-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold-bright);
            box-shadow: 0 0 8px var(--gold-bright);
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 13px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-primary);
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none !important;
            white-space: nowrap;
        }

        .icon-btn:hover {
            background: var(--gold-soft);
            border-color: var(--gold-border);
            color: var(--gold-bright);
            transform: translateY(-1px);
        }

        .icon-btn.active {
            background: var(--gold-soft);
            border-color: var(--gold);
            color: var(--gold-bright);
        }

        .icon-btn.gold-outline {
            border-color: var(--gold-border);
            color: var(--gold-bright);
        }

        .count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--gold);
            color: #0b0b0e;
            font-size: 0.72rem;
            font-weight: 700;
        }

        /* Main Stage */
        .stage {
            position: relative;
            z-index: 10;
            height: calc(100vh - var(--header-h) - var(--dock-h));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 0;
        }

        .stage-caption {
            text-align: center;
            margin-bottom: 24px;
            letter-spacing: 2.6px;
            text-transform: uppercase;
            font-size: 0.76rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stage-caption::before,
        .stage-caption::after {
            content: "";
            width: 44px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        /* Horizontal Photo Reel Shell — Luxury Cinema Gala */
        .reel-shell {
            position: relative;
            width: 100%;
            max-width: 1680px;
            padding: 42px 0;
        }

        /* Warm overhead spotlight halo behind center card */
        .stage-aura {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 520px;
            height: 460px;
            transform: translate(-50%, -50%);
            background: radial-gradient(ellipse at center, rgba(247, 225, 145, 0.16) 0%, rgba(212, 175, 55, 0.06) 42%, transparent 72%);
            pointer-events: none;
            z-index: 1;
            filter: blur(8px);
        }

        /* Top & bottom horizontal gold rails */
        .reel-shell::before,
        .reel-shell::after {
            content: "";
            position: absolute;
            left: 5%;
            right: 5%;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(212, 175, 55, 0.25) 18%, rgba(247, 225, 145, 0.78) 50%, rgba(212, 175, 55, 0.25) 82%, transparent 100%);
            z-index: 5;
        }
        .reel-shell::before { top: 0; }
        .reel-shell::after { bottom: 0; }

        .reel-viewport {
            position: relative;
            width: 100%;
            height: calc(var(--card-h) + 64px);
            overflow: hidden;
            display: flex;
            align-items: center;
            perspective: 1200px;
            -webkit-perspective: 1200px;
        }

        /* Edge fade masks */
        .reel-viewport::before,
        .reel-viewport::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            width: 18%;
            min-width: 80px;
            z-index: 12;
            pointer-events: none;
        }
        .reel-viewport::before {
            left: 0;
            background: linear-gradient(90deg, #060609 0%, rgba(6, 6, 9, 0.88) 40%, transparent 100%);
        }
        .reel-viewport::after {
            right: 0;
            background: linear-gradient(270deg, #060609 0%, rgba(6, 6, 9, 0.88) 40%, transparent 100%);
        }

        /* Sculpted Metallic Gold Spotlight Bezel */
        .center-spotlight {
            position: absolute;
            top: 50%;
            left: 50%;
            width: calc(var(--card-w) + 28px);
            height: calc(var(--card-h) + 28px);
            transform: translate(-50%, -50%);
            border-radius: 26px;
            border: 1.5px solid rgba(247, 225, 145, 0.65);
            background: linear-gradient(135deg, rgba(247, 225, 145, 0.06) 0%, transparent 45%, rgba(212, 175, 55, 0.05) 100%);
            box-shadow:
                0 0 0 1px rgba(212, 175, 55, 0.18),
                0 0 48px rgba(212, 175, 55, 0.28),
                0 24px 60px rgba(0, 0, 0, 0.65),
                inset 0 0 32px rgba(212, 175, 55, 0.09);
            pointer-events: none;
            z-index: 15;
            overflow: hidden;
            transition: box-shadow 0.4s ease, border-color 0.4s ease, transform 0.4s ease;
        }

        /* Sweeping specular light sheen across the spotlight bezel */
        .center-spotlight::before {
            content: "";
            position: absolute;
            inset: -40%;
            background: linear-gradient(115deg, transparent 38%, rgba(255, 245, 200, 0.16) 50%, transparent 62%);
            transform: translateX(-100%);
            animation: bezelSheen 5.5s ease-in-out infinite;
        }

        @keyframes bezelSheen {
            0%, 35% { transform: translateX(-100%); }
            75%, 100% { transform: translateX(100%); }
        }

        .bezel-corner {
            position: absolute;
            width: 24px;
            height: 24px;
            border-color: var(--gold-bright);
            border-style: solid;
            pointer-events: none;
            z-index: 16;
            filter: drop-shadow(0 0 6px rgba(247, 225, 145, 0.8));
        }
        .bezel-corner.tl { top: -1px; left: -1px; border-width: 3px 0 0 3px; border-top-left-radius: 26px; }
        .bezel-corner.tr { top: -1px; right: -1px; border-width: 3px 3px 0 0; border-top-right-radius: 26px; }
        .bezel-corner.bl { bottom: -1px; left: -1px; border-width: 0 0 3px 3px; border-bottom-left-radius: 26px; }
        .bezel-corner.br { bottom: -1px; right: -1px; border-width: 0 3px 3px 0; border-bottom-right-radius: 26px; }

        .center-spotlight.locked {
            border-color: #fff3c4;
            transform: translate(-50%, -50%) scale(1.05);
            box-shadow:
                0 0 0 3px rgba(212, 175, 55, 0.42),
                0 0 80px rgba(247, 225, 145, 0.7),
                0 0 130px rgba(212, 175, 55, 0.35),
                inset 0 0 40px rgba(247, 225, 145, 0.18);
            animation: lockPulse 0.9s ease-out;
        }

        @keyframes lockPulse {
            0% { transform: translate(-50%, -50%) scale(1); }
            42% { transform: translate(-50%, -50%) scale(1.09); }
            100% { transform: translate(-50%, -50%) scale(1.05); }
        }

        /* Sculpted SVG Diamond-Gold Indicator Needles */
        .needle {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 34px;
            height: 30px;
            z-index: 18;
            pointer-events: none;
            filter: drop-shadow(0 0 12px rgba(247, 225, 145, 0.9));
            transition: transform 0.06s ease-out;
        }

        .needle.top { top: 6px; transform-origin: 50% 0%; }
        .needle.bottom { bottom: 6px; transform-origin: 50% 100%; }

        .needle.top.tick { transform: translateX(-50%) scaleY(1.22); }
        .needle.bottom.tick { transform: translateX(-50%) scaleY(1.22); }

        /* Center laser hairline behind cards */
        .center-line {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 1px;
            transform: translateX(-50%);
            background: linear-gradient(180deg, rgba(247, 225, 145, 0.65), rgba(247, 225, 145, 0.08), rgba(247, 225, 145, 0.65));
            z-index: 2;
            pointer-events: none;
        }

        /* Moving Track */
        .reel-track {
            display: flex;
            align-items: center;
            gap: var(--card-gap);
            will-change: transform;
            transform-style: preserve-3d;
            position: relative;
            z-index: 6;
            padding: 0;
        }

        /* Portrait Nominee Card — Frosted Cinema Glass */
        .nominee-card {
            flex: 0 0 var(--card-w);
            width: var(--card-w);
            height: var(--card-h);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            background: #12121a;
            border: 1.5px solid rgba(212, 175, 55, 0.34);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transform-origin: center center;
            will-change: transform, opacity;
            transition: border-color 0.35s ease, box-shadow 0.35s ease;
        }

        /* Subtle dark satin glass tint + diagonal sheen over blurred photos */
        .nominee-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 42%, transparent 25%, rgba(8, 8, 12, 0.56) 100%),
                linear-gradient(135deg, rgba(255, 245, 210, 0.1) 0%, transparent 42%, rgba(0, 0, 0, 0.35) 100%);
            z-index: 2;
            pointer-events: none;
            transition: opacity 0.55s ease;
        }

        .nominee-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
            filter: blur(13px) saturate(1.12) brightness(0.76);
            transform: scale(1.12);
            transition: filter 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .nominee-card-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #1b1812 0%, #0e0e14 100%);
            color: var(--gold-bright);
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 700;
            filter: blur(14px);
            transition: filter 0.65s ease;
        }

        .nominee-card-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 44px 14px 16px;
            background: linear-gradient(180deg, transparent 0%, rgba(5, 5, 8, 0.72) 45%, rgba(5, 5, 8, 0.96) 100%);
            text-align: center;
            z-index: 3;
        }

        .nominee-card-name {
            font-size: 0.98rem;
            font-weight: 600;
            color: #fff;
            line-height: 1.25;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.95);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            filter: blur(7px);
            opacity: 0.58;
            user-select: none;
            transition: filter 0.55s ease, opacity 0.55s ease;
        }

        /* Classy Gold Crest / Star Medallion on blurred cards */
        .mystery-crest {
            position: absolute;
            top: 46%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 35% 30%, rgba(247, 225, 145, 0.22), rgba(10, 10, 14, 0.68));
            border: 1.5px solid rgba(247, 225, 145, 0.58);
            box-shadow: 0 0 24px rgba(212, 175, 55, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            color: var(--gold-bright);
            font-size: 1.2rem;
            z-index: 4;
            pointer-events: none;
            transition: opacity 0.45s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .mystery-crest::after {
            content: "";
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 1px solid rgba(247, 225, 145, 0.22);
        }

        /* Winning card smoothly unblurs into crystal-clear focus */
        .nominee-card.is-winner {
            border-color: var(--gold-bright);
            box-shadow: 0 0 46px rgba(247, 225, 145, 0.7), 0 20px 54px rgba(0, 0, 0, 0.85);
            z-index: 9;
        }

        .nominee-card.is-winner::before {
            opacity: 0.15;
        }

        .nominee-card.is-winner .mystery-crest {
            opacity: 0;
            transform: translate(-50%, -50%) scale(1.55) rotate(25deg);
        }

        .nominee-card.is-winner img {
            filter: blur(0) saturate(1.06) brightness(1);
            transform: scale(1);
        }

        .nominee-card.is-winner .nominee-card-fallback {
            filter: blur(0);
        }

        .nominee-card.is-winner .nominee-card-name {
            filter: blur(0);
            opacity: 1;
            user-select: auto;
        }

        .nominee-card.dimmed {
            filter: brightness(0.28) saturate(0.45);
        }

        .mystery-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 14px;
            border-radius: 999px;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--gold-bright);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* Empty / Completed Overlay */
        .empty-state {
            position: absolute;
            inset: 0;
            z-index: 22;
            background: rgba(8, 8, 12, 0.9);
            backdrop-filter: blur(8px);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 36px;
        }

        .empty-state.show { display: flex; }

        .empty-state .trophy-ring {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            background: var(--gold-soft);
            border: 1px solid var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--gold-bright);
            margin-bottom: 18px;
            box-shadow: 0 0 34px rgba(212, 175, 55, 0.28);
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold-bright);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 0.92rem;
            max-width: 360px;
            margin-bottom: 22px;
        }

        /* Bottom Action Dock */
        .action-dock {
            position: relative;
            z-index: 25;
            height: var(--dock-h);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 24px 8px;
        }

        .dock-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-gold-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            border-radius: 999px;
            padding: 14px 40px;
            font-size: 1.02rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #141006;
            background: linear-gradient(135deg, #fff0b3 0%, var(--gold) 58%, #bc931e 100%);
            box-shadow: 0 8px 28px rgba(212, 175, 55, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .btn-gold-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 14px 36px rgba(212, 175, 55, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        .btn-gold-primary:active:not(:disabled) { transform: translateY(0); }
        .btn-gold-primary:disabled { opacity: 0.5; cursor: not-allowed; }

        .shortcut-hint {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--text-muted);
            font-size: 0.76rem;
        }

        .kbd {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text-primary);
            font-size: 0.7rem;
            font-weight: 600;
            margin-right: 4px;
        }

        /* Hall of Fame Drawer */
        .drawer-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.62);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 990;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .drawer-backdrop.open { opacity: 1; pointer-events: auto; }

        .hof-drawer {
            position: fixed;
            top: 0;
            right: 0;
            width: 390px;
            max-width: 92vw;
            height: 100vh;
            background: rgba(14, 14, 19, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-left: 1px solid var(--gold-border);
            box-shadow: -20px 0 60px rgba(0, 0, 0, 0.65);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transform: translateX(100%);
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .hof-drawer.open { transform: translateX(0); }

        .hof-header {
            padding: 20px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .hof-title {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            color: var(--gold-bright);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .drawer-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .drawer-close:hover { color: #fff; border-color: var(--gold-border); background: var(--gold-soft); }

        .hof-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 14px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .hof-stat-card {
            padding: 10px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        .hof-stat-value { font-size: 1.35rem; font-weight: 700; color: var(--gold-bright); line-height: 1.1; }
        .hof-stat-label { font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.8px; }

        .hof-body { flex: 1; overflow-y: auto; padding: 16px 22px; }
        .hof-body::-webkit-scrollbar { width: 6px; }
        .hof-body::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.3); border-radius: 999px; }

        .hof-empty { text-align: center; padding: 48px 18px; color: var(--text-muted); }
        .hof-empty i { font-size: 2.2rem; color: rgba(212, 175, 55, 0.35); margin-bottom: 12px; }

        .winner-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(212, 175, 55, 0.16);
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .winner-item:hover { background: var(--gold-soft); border-color: var(--gold); transform: translateX(-2px); }
        .winner-item-rank { width: 24px; font-size: 0.75rem; font-weight: 700; color: var(--gold); text-align: center; flex-shrink: 0; }
        .winner-item-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid var(--gold); background: #1a1a22; flex-shrink: 0; }
        .winner-item-meta { min-width: 0; flex: 1; }
        .winner-item-name { font-size: 0.92rem; font-weight: 600; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .winner-item-award { font-size: 0.76rem; color: var(--gold-bright); opacity: 0.85; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .hof-footer { padding: 16px 22px; border-top: 1px solid rgba(255, 255, 255, 0.08); display: flex; gap: 10px; }

        .btn-danger-soft {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            border-radius: 10px;
            background: rgba(224, 82, 82, 0.12);
            border: 1px solid rgba(224, 82, 82, 0.35);
            color: #ff9c9c;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-danger-soft:hover { background: rgba(224, 82, 82, 0.24); border-color: var(--danger); color: #fff; }

        /* Winner Spotlight Modal */
        .modal-backdrop.show { opacity: 0.86; background: #030305; }

        #winnerModal .modal-content {
            background: radial-gradient(circle at 20% 20%, rgba(212, 175, 55, 0.14), transparent 55%), #0c0c12;
            border: 1px solid var(--gold);
            border-radius: 26px;
            box-shadow: 0 0 0 1px rgba(212, 175, 55, 0.2), 0 30px 90px rgba(0, 0, 0, 0.85), 0 0 70px rgba(212, 175, 55, 0.2);
            overflow: hidden;
            color: var(--text-primary);
            position: relative;
        }

        .modal-close-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            z-index: 20;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(212, 175, 55, 0.35);
            background: rgba(0, 0, 0, 0.45);
            color: var(--gold-bright);
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-close-btn:hover { background: var(--gold); color: #0b0b0e; }

        .media-stage {
            position: relative;
            height: 460px;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid var(--gold);
            background: #0a0a0f;
            box-shadow: 0 16px 46px rgba(0, 0, 0, 0.7), 0 0 32px rgba(212, 175, 55, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .media-blur-bg {
            position: absolute;
            inset: -20px;
            background-size: cover;
            background-position: center;
            filter: blur(26px) brightness(0.32) saturate(1.2);
            transform: scale(1.08);
            z-index: 0;
        }

        .winner-img, .winner-video { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: contain; }

        .winner-badge-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--gold-soft);
            border: 1px solid var(--gold);
            color: var(--gold-bright);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .winner-name {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.1rem, 4vw, 3.3rem);
            font-weight: 700;
            line-height: 1.12;
            color: #fff;
            text-shadow: 0 0 28px rgba(212, 175, 55, 0.35);
            margin-bottom: 22px;
        }

        .winner-controls { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 22px; }

        .btn-song {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 22px;
            border-radius: 999px;
            border: 1px solid var(--gold-border);
            background: rgba(255, 255, 255, 0.04);
            color: var(--gold-bright);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-song:hover:not(:disabled) { background: var(--gold-soft); border-color: var(--gold); color: var(--gold-bright); }
        .btn-song.playing { background: var(--gold); color: #141006; border-color: var(--gold-bright); }
        .btn-song:disabled { opacity: 0.4; cursor: not-allowed; }

        .eq-bars { display: none; align-items: flex-end; gap: 2px; height: 14px; }
        .btn-song.playing .eq-bars { display: inline-flex; }
        .eq-bars span { width: 3px; background: #141006; border-radius: 2px; animation: eqBounce 0.7s ease-in-out infinite alternate; }
        .eq-bars span:nth-child(1) { height: 6px; animation-delay: 0s; }
        .eq-bars span:nth-child(2) { height: 14px; animation-delay: 0.2s; }
        .eq-bars span:nth-child(3) { height: 9px; animation-delay: 0.4s; }

        @keyframes eqBounce { from { transform: scaleY(0.35); } to { transform: scaleY(1); } }

        .btn-reveal {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 24px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, var(--gold-bright) 0%, var(--gold) 100%);
            color: #141006;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.35);
            transition: all 0.2s ease;
        }
        .btn-reveal:hover { transform: translateY(-1px); filter: brightness(1.06); }

        .award-reveal-card {
            display: none;
            padding: 20px 22px;
            border-radius: 16px;
            background: rgba(212, 175, 55, 0.08);
            border: 1px solid rgba(212, 175, 55, 0.34);
            animation: revealSlide 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .award-reveal-card.show { display: block; }

        @keyframes revealSlide {
            from { opacity: 0; transform: translateY(18px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .award-title-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.95rem;
            font-weight: 700;
            color: var(--gold-bright);
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .award-desc-text {
            font-size: 0.98rem;
            line-height: 1.6;
            color: rgba(248, 245, 236, 0.88);
            border-left: 3px solid var(--gold);
            padding-left: 14px;
            margin: 0;
        }

        #resetModal .modal-content {
            background: #121218;
            border: 1px solid var(--gold-border);
            border-radius: 18px;
            color: var(--text-primary);
        }

        .app-toast {
            position: fixed;
            bottom: 102px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: rgba(18, 18, 24, 0.96);
            border: 1px solid var(--gold-border);
            color: var(--gold-bright);
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 500;
            z-index: 1200;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }
        .app-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        @media (max-width: 991px) {
            :root { --card-w: 180px; --card-h: 248px; --card-gap: 16px; }
            .app-header { grid-template-columns: auto 1fr auto; padding: 0 14px; }
            .brand-eyebrow, .shortcut-hint, .btn-label, .progress-pill { display: none; }
            .brand-title { font-size: 1rem; white-space: normal; line-height: 1.15; }
            .media-stage { height: 320px; margin-bottom: 22px; }
            .winner-name, .winner-badge-wrap { text-align: center; }
            .winner-controls { justify-content: center; }
        }

        @media (max-width: 576px) {
            :root { --card-w: 156px; --card-h: 214px; --card-gap: 12px; }
            .btn-gold-primary { padding: 12px 26px; font-size: 0.9rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            #sparksCanvas { display: none; }
            .eq-bars span { animation: none; }
        }
    </style>
</head>
<body>
    <div class="udaan-beams"></div>
    <canvas id="sparksCanvas" aria-hidden="true"></canvas>

    <!-- Header -->
    <header class="app-header">
        <div class="brand-wrap">
            <?php if ($logoUrl !== ''): ?>
            <img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($companyName !== '' ? $companyName . ' Logo' : 'Event Logo', ENT_QUOTES, 'UTF-8'); ?>" class="brand-logo" onerror="this.style.display='none'">
            <?php endif; ?>
            <span class="progress-pill" id="progressPill">
                <span class="dot"></span>
                <span id="progressText">0 / 0 Awarded</span>
            </span>
        </div>

        <div class="brand-center">
            <?php if ($companyName !== ''): ?>
            <div class="brand-eyebrow"><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?> Presents</div>
            <?php endif; ?>
            <h1 class="brand-title"><?php echo htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8'); ?></h1>
        </div>

        <div class="header-actions">
            <button id="muteBtn" class="icon-btn" onclick="toggleMute()" title="Toggle sound (M)" aria-label="Toggle sound">
                <i class="fas fa-volume-up"></i>
                <span class="btn-label">Sound</span>
            </button>
            <button id="fullscreenBtn" class="icon-btn" onclick="toggleFullscreen()" title="Toggle fullscreen (F)" aria-label="Toggle fullscreen">
                <i class="fas fa-expand"></i>
            </button>
            <a href="admin.php" class="icon-btn" title="Manage Awards">
                <i class="fas fa-cog"></i>
                <span class="btn-label">Manage</span>
            </a>
            <button id="hofToggleBtn" class="icon-btn gold-outline" onclick="toggleDrawer()" title="Hall of Fame (H)">
                <i class="fas fa-trophy"></i>
                <span class="btn-label">Winners</span>
                <span class="count-badge" id="winnerCountBadge">0</span>
            </button>
        </div>
    </header>

    <!-- Main Horizontal Photo Reel Stage -->
    <main class="stage">
        <div class="mystery-pill" id="mysteryPill"><i class="fas fa-lock"></i> <span>Mystery Mode Active</span></div>
        <div class="stage-caption" id="stageCaption">Next Grand Winner Spotlight</div>

        <div class="reel-shell">
            <div class="stage-aura" aria-hidden="true"></div>

            <!-- Sculpted SVG Diamond-Gold Pointers -->
            <div class="needle top" id="needleTop" aria-hidden="true">
                <svg viewBox="0 0 34 30" width="34" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="ngTop" x1="17" y1="0" x2="17" y2="28" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fff6d4"/>
                            <stop offset="55%" stop-color="#f0d06b"/>
                            <stop offset="100%" stop-color="#a87f1e"/>
                        </linearGradient>
                    </defs>
                    <path d="M17 28L3 4H31L17 28Z" fill="url(#ngTop)" stroke="#fff6d4" stroke-width="1"/>
                    <path d="M17 20L10 6H24L17 20Z" fill="#0d0b08" fill-opacity="0.35"/>
                </svg>
            </div>
            <div class="needle bottom" id="needleBottom" aria-hidden="true">
                <svg viewBox="0 0 34 30" width="34" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="ngBot" x1="17" y1="30" x2="17" y2="2" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#fff6d4"/>
                            <stop offset="55%" stop-color="#f0d06b"/>
                            <stop offset="100%" stop-color="#a87f1e"/>
                        </linearGradient>
                    </defs>
                    <path d="M17 2L3 26H31L17 2Z" fill="url(#ngBot)" stroke="#fff6d4" stroke-width="1"/>
                    <path d="M17 10L10 24H24L17 10Z" fill="#0d0b08" fill-opacity="0.35"/>
                </svg>
            </div>

            <div class="reel-viewport" id="reelViewport">
                <div class="center-line" aria-hidden="true"></div>
                <div class="center-spotlight" id="centerSpotlight" aria-hidden="true">
                    <span class="bezel-corner tl"></span>
                    <span class="bezel-corner tr"></span>
                    <span class="bezel-corner bl"></span>
                    <span class="bezel-corner br"></span>
                </div>
                <div class="reel-track" id="reelTrack"></div>

                <div class="empty-state" id="emptyState">
                    <div class="trophy-ring"><i class="fas fa-crown"></i></div>
                    <h3 id="emptyStateTitle">All Awards Presented!</h3>
                    <p id="emptyStateDesc">Every nominee has taken flight at Udaan Awards 2026. Review winners in the Hall of Fame or reset for another round.</p>
                    <div class="d-flex" style="gap:10px;">
                        <button class="icon-btn gold-outline" onclick="toggleDrawer()"><i class="fas fa-trophy"></i> View Winners</button>
                        <button class="btn-gold-primary" style="padding:10px 24px; font-size:0.84rem;" onclick="openResetModal()"><i class="fas fa-redo"></i> Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bottom Action Dock -->
    <footer class="action-dock">
        <div class="dock-row">
            <button class="btn-gold-primary" id="rollBtn" onclick="startReel()">
                <i class="fas fa-play"></i>
                <span id="rollBtnLabel">Roll &amp; Reveal Winner</span>
            </button>
            <button class="icon-btn" id="dockResetBtn" onclick="openResetModal()" title="Reset local awards &amp; start fresh" style="height:50px; padding:0 18px; border-radius:999px;">
                <i class="fas fa-redo"></i>
                <span>Start Fresh</span>
            </button>
        </div>
        <div class="shortcut-hint">
            <span><span class="kbd">Space</span>Roll Reel</span>
            <span><span class="kbd">H</span>Hall of Fame</span>
            <span><span class="kbd">M</span>Mute</span>
            <span><span class="kbd">F</span>Fullscreen</span>
        </div>
    </footer>

    <!-- Hall of Fame Drawer -->
    <div class="drawer-backdrop" id="drawerBackdrop" onclick="toggleDrawer(false)"></div>
    <aside class="hof-drawer" id="hofDrawer" aria-label="Hall of Fame">
        <div class="hof-header">
            <h2 class="hof-title"><i class="fas fa-trophy"></i> Hall of Fame</h2>
            <button class="drawer-close" onclick="toggleDrawer(false)" aria-label="Close drawer"><i class="fas fa-times"></i></button>
        </div>

        <div class="hof-stats">
            <div class="hof-stat-card">
                <div class="hof-stat-value" id="statAwarded">0</div>
                <div class="hof-stat-label">Awarded</div>
            </div>
            <div class="hof-stat-card">
                <div class="hof-stat-value" id="statRemaining">0</div>
                <div class="hof-stat-label">Remaining</div>
            </div>
        </div>

        <div class="hof-body" id="winnersList"></div>

        <div class="hof-footer">
            <a href="admin.php" class="icon-btn" style="flex:1; height:40px;"><i class="fas fa-cog"></i> Manage</a>
            <button class="btn-danger-soft" onclick="openResetModal()"><i class="fas fa-redo"></i> Reset All</button>
        </div>
    </aside>

    <!-- Winner Spotlight Modal -->
    <div class="modal fade" id="winnerModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="winnerName">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="modal-close-btn" onclick="closeModal()" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body p-4 p-lg-5">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="media-stage">
                                <div class="media-blur-bg" id="mediaBlurBg"></div>
                                <video id="winnerVideo" class="winner-video d-none" loop playsinline></video>
                                <img src="" id="winnerPhoto" class="winner-img d-none" alt="Winner photo">
                            </div>
                        </div>
                        <div class="col-lg-6 pl-lg-5">
                            <div class="winner-badge-wrap">
                                <span class="winner-badge-label"><i class="fas fa-crown"></i> <?php echo htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8'); ?> Winner</span>
                            </div>
                            <div id="winnerName" class="winner-name"></div>

                            <div class="winner-controls">
                                <button id="musicToggleBtn" class="btn-song" type="button">
                                    <span class="eq-bars" aria-hidden="true"><span></span><span></span><span></span></span>
                                    <i class="fas fa-play" id="musicIcon"></i>
                                    <span id="musicLabel">Play Winner Song</span>
                                </button>
                                <a id="songDownloadBtn" class="btn-song d-none" href="#" download title="Download winner song" aria-label="Download winner song" style="text-decoration:none; padding: 11px 16px;">
                                    <i class="fas fa-download"></i>
                                    <span>Download</span>
                                </a>
                                <button id="revealAwardBtn" class="btn-reveal" type="button">
                                    <i class="fas fa-star"></i>
                                    <span>Reveal Award</span>
                                </button>
                            </div>

                            <div id="hiddenAwardInfo" class="award-reveal-card">
                                <div id="winnerAward" class="award-title-text"></div>
                                <p id="winnerDesc" class="award-desc-text"></p>
                                <button class="btn-gold-primary mt-4 w-100" style="padding:12px 24px; font-size:0.9rem;" onclick="closeModal()">
                                    Continue Event <i class="fas fa-arrow-right ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Reset Confirmation Modal -->
    <div class="modal fade" id="resetModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content p-4 text-center">
                <div class="mb-3" style="font-size:2rem; color:#ff9c9c;"><i class="fas fa-exclamation-triangle"></i></div>
                <h5 class="font-weight-bold mb-2">Reset All Winners?</h5>
                <p class="small mb-4" style="color:var(--text-muted);">This clears the Hall of Fame from this browser and puts all nominees back on the reel.</p>
                <div class="d-flex" style="gap:10px;">
                    <button type="button" class="icon-btn flex-fill" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-danger-soft flex-fill" style="height:38px;" onclick="confirmReset()">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <div class="app-toast" id="appToast"></div>

    <!-- Existing MP3s kept as optional fallback -->
    <audio id="tickSoundFallback" src="sounds/tick.mp3" preload="auto"></audio>
    <audio id="winSoundFallback" src="sounds/win.mp3" preload="auto"></audio>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.4.0/dist/confetti.browser.min.js"></script>

    <script>
        const allEmployees = <?php echo json_encode($employees, JSON_UNESCAPED_UNICODE); ?>;
        const normalizeId = id => String(id);

        let winnerIds = (JSON.parse(localStorage.getItem('winners')) || [])
            .map(normalizeId)
            .filter(id => allEmployees.some(e => normalizeId(e.id) === id));

        let activeEmployees = [];
        let winnerMusic = new Audio();
        let isMuted = false;
        let isRolling = false;
        let isModalOpen = false;
        let currentOffset = 0;

        const tickFallback = document.getElementById('tickSoundFallback');
        const winFallback = document.getElementById('winSoundFallback');
        const reelViewport = document.getElementById('reelViewport');
        const reelTrack = document.getElementById('reelTrack');
        const centerSpotlight = document.getElementById('centerSpotlight');
        const needleTop = document.getElementById('needleTop');
        const needleBottom = document.getElementById('needleBottom');

        // ============================================================
        // Web Audio API Sound Engine (Metallic Tick, Brass Bell, Chime)
        // ============================================================
        let audioCtx = null;
        function ensureAudioCtx() {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return null;
            if (!audioCtx) audioCtx = new Ctx();
            if (audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
            return audioCtx;
        }

        function playTickSound(speedRatio = 0.5) {
            if (isMuted) return;
            const ctx = ensureAudioCtx();
            if (!ctx) {
                tickFallback.currentTime = 0;
                tickFallback.play().catch(() => {});
                return;
            }
            const now = ctx.currentTime;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'triangle';
            const baseFreq = 680 + speedRatio * 420;
            osc.frequency.setValueAtTime(baseFreq, now);
            osc.frequency.exponentialRampToValueAtTime(220, now + 0.038);

            gain.gain.setValueAtTime(0.001, now);
            gain.gain.linearRampToValueAtTime(0.14 + speedRatio * 0.06, now + 0.004);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.045);

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now);
            osc.stop(now + 0.05);
        }

        function playLaunchWhoosh() {
            if (isMuted) return;
            const ctx = ensureAudioCtx();
            if (!ctx) return;
            const now = ctx.currentTime;
            const bufferSize = Math.floor(ctx.sampleRate * 0.5);
            const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
            const data = buffer.getChannelData(0);
            for (let i = 0; i < bufferSize; i++) data[i] = Math.random() * 2 - 1;

            const src = ctx.createBufferSource();
            src.buffer = buffer;

            const filter = ctx.createBiquadFilter();
            filter.type = 'bandpass';
            filter.frequency.setValueAtTime(240, now);
            filter.frequency.exponentialRampToValueAtTime(1400, now + 0.35);
            filter.Q.value = 1.6;

            const gain = ctx.createGain();
            gain.gain.setValueAtTime(0.001, now);
            gain.gain.linearRampToValueAtTime(0.09, now + 0.08);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.48);

            src.connect(filter);
            filter.connect(gain);
            gain.connect(ctx.destination);
            src.start(now);
        }

        function playBellDing() {
            if (isMuted) return;
            const ctx = ensureAudioCtx();
            if (!ctx) {
                winFallback.currentTime = 0;
                winFallback.play().catch(() => {});
                return;
            }
            const now = ctx.currentTime;
            // Resonant brass/crystal bell overtones
            const partials = [
                { freq: 880, amp: 0.24, decay: 2.6 },
                { freq: 1760, amp: 0.14, decay: 1.9 },
                { freq: 2637, amp: 0.10, decay: 1.35 },
                { freq: 3520, amp: 0.055, decay: 0.9 },
                { freq: 1318.5, amp: 0.09, decay: 2.1 }
            ];
            partials.forEach(p => {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(p.freq, now);
                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(p.amp, now + 0.008);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + p.decay);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now);
                osc.stop(now + p.decay + 0.05);
            });
        }

        function playCelebrationChime() {
            if (isMuted) return;
            const ctx = ensureAudioCtx();
            if (!ctx) return;
            const now = ctx.currentTime + 0.12;
            const notes = [523.25, 659.25, 783.99, 1046.5, 1318.5]; // Warm C major ascending fanfare
            notes.forEach((freq, i) => {
                const t = now + i * 0.095;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(freq, t);
                gain.gain.setValueAtTime(0.0001, t);
                gain.gain.linearRampToValueAtTime(0.11, t + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + 1.4);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(t);
                osc.stop(t + 1.45);
            });
        }

        function playRevealSparkle() {
            if (isMuted) return;
            const ctx = ensureAudioCtx();
            if (!ctx) return;
            const now = ctx.currentTime;
            [659.25, 987.77, 1318.5, 1567.98].forEach((freq, i) => {
                const t = now + i * 0.06;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, t);
                gain.gain.setValueAtTime(0.0001, t);
                gain.gain.linearRampToValueAtTime(0.09, t + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.9);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(t);
                osc.stop(t + 0.95);
            });
        }

        // ============================================================
        // Subtle Soaring Gold Sparks ("Udaan" Ambient Particles)
        // ============================================================
        (function initSparks() {
            const c = document.getElementById('sparksCanvas');
            if (!c || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const ctx = c.getContext('2d');
            let w, h;
            const resize = () => { w = c.width = window.innerWidth; h = c.height = window.innerHeight; };
            resize();
            window.addEventListener('resize', resize);

            const sparks = Array.from({ length: 38 }, () => ({
                x: Math.random() * w,
                y: Math.random() * h,
                r: Math.random() * 1.9 + 0.6,
                vy: -(Math.random() * 0.35 + 0.14),
                vx: (Math.random() - 0.5) * 0.18,
                alpha: Math.random() * 0.5 + 0.18
            }));

            function draw() {
                ctx.clearRect(0, 0, w, h);
                sparks.forEach(s => {
                    s.y += s.vy;
                    s.x += s.vx;
                    if (s.y < -10) { s.y = h + 10; s.x = Math.random() * w; }
                    if (s.x < -10) s.x = w + 10;
                    if (s.x > w + 10) s.x = -10;
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(247, 225, 145, ${s.alpha})`;
                    ctx.fill();
                });
                requestAnimationFrame(draw);
            }
            draw();
        })();

        // ============================================================
        // Helpers & UI Sync
        // ============================================================
        function getMetrics() {
            const cs = getComputedStyle(document.documentElement);
            const cardW = parseFloat(cs.getPropertyValue('--card-w')) || 220;
            const gap = parseFloat(cs.getPropertyValue('--card-gap')) || 20;
            return { cardW, gap, stride: cardW + gap };
        }

        function refreshActive() {
            activeEmployees = allEmployees.filter(emp => !winnerIds.includes(normalizeId(emp.id)));
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        function photoUrlFor(emp) {
            return emp.photo ? `images/${encodeURIComponent(emp.photo).replace(/%2F/g, '/')}` : '';
        }

        function getInitials(name) {
            return String(name || '?').trim().split(/\s+/).slice(0, 2).map(p => p[0]).join('').toUpperCase();
        }

        function showToast(msg) {
            const el = document.getElementById('appToast');
            el.textContent = msg;
            el.classList.add('show');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => el.classList.remove('show'), 2200);
        }

        function shuffle(arr) {
            const a = arr.slice();
            for (let i = a.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [a[i], a[j]] = [a[j], a[i]];
            }
            return a;
        }

        function createCardHTML(emp, idx) {
            const url = photoUrlFor(emp);
            const initials = escapeHtml(getInitials(emp.name));
            const safeName = escapeHtml(emp.name);
            const imgBlock = url
                ? `<img src="${url}" alt="${safeName}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                   <div class="nominee-card-fallback" style="display:none;">${initials}</div>`
                : `<div class="nominee-card-fallback">${initials}</div>`;
            return `
                <div class="nominee-card" data-idx="${idx}" data-id="${escapeHtml(normalizeId(emp.id))}">
                    ${imgBlock}
                    <div class="mystery-crest" aria-hidden="true"><i class="fas fa-star"></i></div>
                    <div class="nominee-card-overlay">
                        <div class="nominee-card-name">${safeName}</div>
                    </div>
                </div>`;
        }

        // Prevent duplicate nominees from appearing close together in the reel
        function buildNonRepeatingList(pool, targetLen, forceEndItem = null) {
            if (pool.length === 0) return [];
            const minGap = Math.min(4, Math.max(0, pool.length - 1));
            const result = [];
            while (result.length < targetLen) {
                const recentIds = new Set(result.slice(-minGap).map(e => normalizeId(e.id)));
                let candidates = pool.filter(e => !recentIds.has(normalizeId(e.id)));
                if (candidates.length === 0) candidates = pool;
                const pick = candidates[Math.floor(Math.random() * candidates.length)];
                result.push(pick);
            }
            if (forceEndItem) result.push(forceEndItem);
            return result;
        }

        // Real-time 3D perspective coverflow based on card distance from center spotlight
        function applyCoverflow(trackOffsetX) {
            const { cardW, stride } = getMetrics();
            const vpCenter = reelViewport.clientWidth / 2;
            const cards = reelTrack.children;
            for (let i = 0; i < cards.length; i++) {
                const card = cards[i];
                const cardCenter = trackOffsetX + i * stride + cardW / 2;
                const distPx = cardCenter - vpCenter;
                const norm = distPx / stride; // 0 = dead center, ±1 = immediate neighbor
                const absNorm = Math.min(Math.abs(norm), 3.6);

                const scale = Math.max(0.76, 1.04 - absNorm * 0.11);
                const rotateY = Math.max(-24, Math.min(24, -norm * 10));
                const opacity = Math.max(0.28, 1 - absNorm * 0.2);

                card.style.transform = `scale(${scale.toFixed(3)}) rotateY(${rotateY.toFixed(2)}deg)`;
                card.style.opacity = opacity.toFixed(3);
            }
        }

        function centerCardAtIndex(index) {
            const { cardW, stride } = getMetrics();
            const vpCenter = reelViewport.clientWidth / 2;
            return vpCenter - (index * stride + cardW / 2);
        }

        function renderIdleReel() {
            refreshActive();
            centerSpotlight.classList.remove('locked');
            if (activeEmployees.length === 0) {
                reelTrack.innerHTML = '';
                reelTrack.style.transform = 'translate3d(0,0,0)';
                return;
            }
            const minCards = Math.max(19, activeEmployees.length * 2);
            const displayList = buildNonRepeatingList(activeEmployees, minCards);
            reelTrack.innerHTML = displayList.map((e, i) => createCardHTML(e, i)).join('');
            const startIdx = Math.floor(displayList.length / 2);
            currentOffset = centerCardAtIndex(startIdx);
            reelTrack.style.transform = `translate3d(${currentOffset}px, 0, 0)`;
            applyCoverflow(currentOffset);
        }

        function updateUI() {
            refreshActive();
            const total = allEmployees.length;
            const awarded = winnerIds.length;
            const remaining = activeEmployees.length;

            document.getElementById('progressText').textContent = `${awarded} / ${total} Awarded`;
            document.getElementById('winnerCountBadge').textContent = awarded;
            document.getElementById('statAwarded').textContent = awarded;
            document.getElementById('statRemaining').textContent = remaining;
            const dockResetBtn = document.getElementById('dockResetBtn');
            if (dockResetBtn) dockResetBtn.disabled = awarded === 0;

            const emptyState = document.getElementById('emptyState');
            const rollBtn = document.getElementById('rollBtn');
            const caption = document.getElementById('stageCaption');
            const mysteryPill = document.getElementById('mysteryPill');

            if (total === 0) {
                emptyState.classList.add('show');
                document.getElementById('emptyStateTitle').textContent = 'No Nominees Yet';
                document.getElementById('emptyStateDesc').textContent = 'Add award entries from the Manage panel to launch the Udaan Awards 2026 reel.';
                rollBtn.disabled = true;
                caption.textContent = 'Awaiting Nominees';
                mysteryPill.innerHTML = '<i class="fas fa-hourglass-start"></i> <span>Ready to Add Nominees</span>';
            } else if (remaining === 0) {
                emptyState.classList.add('show');
                document.getElementById('emptyStateTitle').textContent = 'All Awards Presented!';
                document.getElementById('emptyStateDesc').textContent = 'Every nominee has taken flight at Udaan Awards 2026. Review winners in the Hall of Fame or reset for another round.';
                rollBtn.disabled = true;
                caption.textContent = 'Celebration Complete';
                mysteryPill.innerHTML = '<i class="fas fa-crown"></i> <span>Event Complete</span>';
            } else {
                emptyState.classList.remove('show');
                rollBtn.disabled = isRolling;
                caption.textContent = `${remaining} Nominee${remaining === 1 ? '' : 's'} Remaining`;
                mysteryPill.innerHTML = '<i class="fas fa-lock"></i> <span>Mystery Mode Active</span>';
            }

            // Hall of Fame drawer list
            const list = document.getElementById('winnersList');
            if (awarded === 0) {
                list.innerHTML = `
                    <div class="hof-empty">
                        <i class="fas fa-award d-block"></i>
                        <div class="font-weight-semibold mb-1" style="color:var(--text-primary);">No winners yet</div>
                        <div class="small">Roll the reel to crown the first Udaan 2026 winner.</div>
                    </div>`;
            } else {
                list.innerHTML = winnerIds.map((id, idx) => {
                    const emp = allEmployees.find(e => normalizeId(e.id) === id);
                    if (!emp) return '';
                    return `
                        <div class="winner-item" onclick="openWinnerInfo('${escapeHtml(id)}')">
                            <div class="winner-item-rank">#${idx + 1}</div>
                            <img src="${photoUrlFor(emp)}" alt="${escapeHtml(emp.name)}" class="winner-item-avatar" onerror="this.style.visibility='hidden'">
                            <div class="winner-item-meta">
                                <div class="winner-item-name">${escapeHtml(emp.name)}</div>
                                <div class="winner-item-award">${escapeHtml(emp.award_title || 'Udaan 2026 Winner')}</div>
                            </div>
                            <i class="fas fa-chevron-right" style="color:var(--text-muted); font-size:0.72rem;"></i>
                        </div>`;
                }).join('');
            }
        }

        function pulseNeedles() {
            needleTop.classList.add('tick');
            needleBottom.classList.add('tick');
            clearTimeout(window.__needleTimer);
            window.__needleTimer = setTimeout(() => {
                needleTop.classList.remove('tick');
                needleBottom.classList.remove('tick');
            }, 65);
        }

        // ============================================================
        // Horizontal Photo Reel Animation (Single Dramatic Pass ~7.5s)
        // ============================================================
        function startReel() {
            if (isRolling || isModalOpen) return;
            refreshActive();
            if (activeEmployees.length === 0) return;

            ensureAudioCtx();
            toggleDrawer(false);
            isRolling = true;
            centerSpotlight.classList.remove('locked');
            document.getElementById('rollBtn').disabled = true;
            document.getElementById('rollBtnLabel').textContent = 'Rolling…';
            document.getElementById('stageCaption').textContent = 'Selecting Next Grand Winner…';
            document.getElementById('mysteryPill').innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Revealing Next Winner…</span>';

            // Choose winner randomly from remaining nominees
            const winner = activeEmployees[Math.floor(Math.random() * activeEmployees.length)];

            // Build long non-repeating dramatic strip with winner placed at winnerIndex
            const totalBefore = 58 + Math.floor(Math.random() * 14);
            const trailingBuffer = 10;
            const strip = buildNonRepeatingList(activeEmployees, totalBefore, winner);

            const winnerIndex = strip.length - 1;
            const tailPool = activeEmployees.length > 1
                ? activeEmployees.filter(e => normalizeId(e.id) !== normalizeId(winner.id))
                : activeEmployees;
            const tail = buildNonRepeatingList(tailPool, trailingBuffer);
            strip.push(...tail);

            reelTrack.innerHTML = strip.map((e, i) => createCardHTML(e, i)).join('');

            const { stride, cardW } = getMetrics();
            const startIndex = 4;
            const startX = centerCardAtIndex(startIndex);
            // Subtle near-miss tease offset inside card margin, then snaps dead-center
            const teaseSign = Math.random() > 0.5 ? 1 : -1;
            const teaseOffset = teaseSign * (cardW * 0.28);
            const exactEndX = centerCardAtIndex(winnerIndex);
            const teaseEndX = exactEndX + teaseOffset;

            const duration = 7200;
            const startTime = performance.now();
            let lastCardIdx = startIndex;

            playLaunchWhoosh();

            function easeOutExpoish(t) {
                return 1 - Math.pow(1 - t, 4.6);
            }

            function animate(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Phase 1 (0 -> 0.88): Dramatic deceleration to subtle near-miss
                // Phase 2 (0.88 -> 1.0): Crisp slow-motion lock right onto winner center
                let x;
                if (progress < 0.88) {
                    const p1 = progress / 0.88;
                    x = startX + (teaseEndX - startX) * easeOutExpoish(p1);
                } else {
                    const p2 = (progress - 0.88) / 0.12;
                    const smooth = 1 - Math.pow(1 - p2, 3);
                    x = teaseEndX + (exactEndX - teaseEndX) * smooth;
                }

                currentOffset = x;
                reelTrack.style.transform = `translate3d(${x}px, 0, 0)`;
                applyCoverflow(x);

                // Calculate which card is crossing the center needle
                const vpCenter = reelViewport.clientWidth / 2;
                const centerIdx = Math.round((vpCenter - x - cardW / 2) / stride);
                if (centerIdx !== lastCardIdx) {
                    lastCardIdx = centerIdx;
                    const speedRatio = Math.max(0, 1 - progress);
                    playTickSound(speedRatio);
                    pulseNeedles();
                }

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    finalizeWinner(winner, winnerIndex);
                }
            }

            requestAnimationFrame(animate);
        }

        function fireConfetti(intensity = 1) {
            if (typeof confetti !== 'function') return;
            const colors = ['#fff0b3', '#f7e191', '#d4af37', '#ffffff', '#ffad42'];
            confetti({ particleCount: Math.round(160 * intensity), spread: 100, origin: { y: 0.5 }, colors });
            setTimeout(() => {
                confetti({ particleCount: Math.round(80 * intensity), angle: 60, spread: 62, origin: { x: 0, y: 0.62 }, colors });
                confetti({ particleCount: Math.round(80 * intensity), angle: 120, spread: 62, origin: { x: 1, y: 0.62 }, colors });
            }, 220);
        }

        function finalizeWinner(winner, winnerIndex) {
            // Highlight winning card & dim neighbors
            reelTrack.querySelectorAll('.nominee-card').forEach(card => {
                const idx = Number(card.getAttribute('data-idx'));
                if (idx === winnerIndex) {
                    card.classList.add('is-winner');
                    card.style.transform = 'scale(1.06) rotateY(0deg)';
                    card.style.opacity = '1';
                } else {
                    card.classList.add('dimmed');
                }
            });

            centerSpotlight.classList.add('locked');
            document.getElementById('mysteryPill').innerHTML = '<i class="fas fa-unlock"></i> <span>Winner Unlocked!</span>';
            document.getElementById('stageCaption').textContent = `Congratulations ${winner.name}!`;

            // Bell ding + warm celebration chime + confetti
            playBellDing();
            playCelebrationChime();
            fireConfetti(1);

            const wId = normalizeId(winner.id);
            if (!winnerIds.includes(wId)) {
                winnerIds.push(wId);
                localStorage.setItem('winners', JSON.stringify(winnerIds));
            }

            // Hold spotlight pause so audience cheers before opening modal
            setTimeout(() => {
                isRolling = false;
                document.getElementById('rollBtnLabel').textContent = 'Roll & Reveal Winner';
                updateUI();
                openWinnerInfo(wId);
            }, 1250);
        }

        function setSongBtnPlaying(playing) {
            const btn = document.getElementById('musicToggleBtn');
            const icon = document.getElementById('musicIcon');
            const label = document.getElementById('musicLabel');
            if (playing) {
                btn.classList.add('playing');
                icon.className = 'fas fa-pause';
                label.textContent = 'Pause Song';
            } else {
                btn.classList.remove('playing');
                icon.className = 'fas fa-play';
                label.textContent = 'Play Winner Song';
            }
        }

        function openWinnerInfo(empId) {
            const winner = allEmployees.find(e => normalizeId(e.id) === normalizeId(empId));
            if (!winner) return;

            toggleDrawer(false);
            isModalOpen = true;

            document.getElementById('hiddenAwardInfo').classList.remove('show');
            document.getElementById('revealAwardBtn').style.display = 'inline-flex';
            document.getElementById('winnerName').textContent = winner.name || 'Winner';
            document.getElementById('winnerAward').textContent = winner.award_title || 'Udaan Excellence Award';
            document.getElementById('winnerDesc').textContent = winner.description || 'Congratulations on this soaring achievement at Udaan Awards 2026!';

            const photoEl = document.getElementById('winnerPhoto');
            const videoEl = document.getElementById('winnerVideo');
            const blurBg = document.getElementById('mediaBlurBg');
            const photoUrl = photoUrlFor(winner);

            blurBg.style.backgroundImage = photoUrl ? `url("${photoUrl}")` : 'none';

            if (winner.video_url) {
                videoEl.src = `videos/${encodeURIComponent(winner.video_url).replace(/%2F/g, '/')}`;
                videoEl.classList.remove('d-none');
                photoEl.classList.add('d-none');
                videoEl.play().catch(() => {});
            } else {
                videoEl.pause();
                photoEl.src = photoUrl;
                photoEl.classList.remove('d-none');
                videoEl.classList.add('d-none');
            }

            // Song & Download buttons (waits for host click)
            winnerMusic.pause();
            winnerMusic.currentTime = 0;
            setSongBtnPlaying(false);

            const musicBtn = document.getElementById('musicToggleBtn');
            const downloadBtn = document.getElementById('songDownloadBtn');
            const hasSong = Boolean(winner.song_url && winner.song_url.trim() !== '');
            musicBtn.disabled = !hasSong;
            document.getElementById('musicLabel').textContent = hasSong ? 'Play Winner Song' : 'No Song Added';

            if (hasSong) {
                const songUrl = `songs/${encodeURIComponent(winner.song_url).replace(/%2F/g, '/')}`;
                downloadBtn.href = songUrl;
                downloadBtn.setAttribute('download', winner.song_url);
                downloadBtn.classList.remove('d-none');
            } else {
                downloadBtn.href = '#';
                downloadBtn.classList.add('d-none');
            }

            musicBtn.onclick = () => {
                if (!hasSong) return;
                if (winnerMusic.paused) {
                    const targetSrc = `songs/${encodeURIComponent(winner.song_url).replace(/%2F/g, '/')}`;
                    if (!winnerMusic.src.endsWith(targetSrc)) {
                        winnerMusic.src = targetSrc;
                    }
                    winnerMusic.muted = isMuted;
                    winnerMusic.play().then(() => setSongBtnPlaying(true)).catch(() => {
                        showToast('Could not play audio file');
                    });
                } else {
                    winnerMusic.pause();
                    setSongBtnPlaying(false);
                }
            };

            document.getElementById('revealAwardBtn').onclick = () => {
                document.getElementById('revealAwardBtn').style.display = 'none';
                document.getElementById('hiddenAwardInfo').classList.add('show');
                playRevealSparkle();
                fireConfetti(0.8);
            };

            $('#winnerModal').modal('show');
        }

        function closeModal() {
            winnerMusic.pause();
            winnerMusic.currentTime = 0;
            setSongBtnPlaying(false);

            const videoEl = document.getElementById('winnerVideo');
            videoEl.pause();
            videoEl.src = '';

            $('#winnerModal').modal('hide');
            isModalOpen = false;
            updateUI();
            renderIdleReel();
        }

        function toggleDrawer(force) {
            const drawer = document.getElementById('hofDrawer');
            const backdrop = document.getElementById('drawerBackdrop');
            const shouldOpen = typeof force === 'boolean' ? force : !drawer.classList.contains('open');
            drawer.classList.toggle('open', shouldOpen);
            backdrop.classList.toggle('open', shouldOpen);
        }

        function openResetModal() {
            toggleDrawer(false);
            $('#resetModal').modal('show');
        }

        function confirmReset() {
            localStorage.removeItem('winners');
            winnerIds = [];
            $('#resetModal').modal('hide');
            updateUI();
            renderIdleReel();
            showToast('Awards reset — ready to start fresh!');
        }

        function toggleMute() {
            isMuted = !isMuted;
            winnerMusic.muted = isMuted;
            tickFallback.muted = isMuted;
            winFallback.muted = isMuted;

            const btn = document.getElementById('muteBtn');
            btn.classList.toggle('active', isMuted);
            btn.innerHTML = isMuted
                ? '<i class="fas fa-volume-mute"></i><span class="btn-label">Muted</span>'
                : '<i class="fas fa-volume-up"></i><span class="btn-label">Sound</span>';
            showToast(isMuted ? 'Sound muted' : 'Sound enabled');
        }

        function toggleFullscreen() {
            const icon = document.querySelector('#fullscreenBtn i');
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().then(() => { icon.className = 'fas fa-compress'; }).catch(() => {});
            } else {
                document.exitFullscreen().then(() => { icon.className = 'fas fa-expand'; }).catch(() => {});
            }
        }

        document.addEventListener('fullscreenchange', () => {
            document.querySelector('#fullscreenBtn i').className = document.fullscreenElement ? 'fas fa-compress' : 'fas fa-expand';
        });

        window.addEventListener('resize', () => {
            if (!isRolling && !isModalOpen) renderIdleReel();
        });

        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            if (e.code === 'Space' && !isModalOpen) {
                e.preventDefault();
                startReel();
            } else if (e.key === 'Escape') {
                if (isModalOpen) closeModal();
                else toggleDrawer(false);
            } else if (e.key.toLowerCase() === 'h' && !isModalOpen) {
                toggleDrawer();
            } else if (e.key.toLowerCase() === 'm') {
                toggleMute();
            } else if (e.key.toLowerCase() === 'f') {
                toggleFullscreen();
            }
        });

        winnerMusic.addEventListener('ended', () => setSongBtnPlaying(false));

        $(document).ready(() => {
            updateUI();
            renderIdleReel();
        });
    </script>
</body>
</html>
