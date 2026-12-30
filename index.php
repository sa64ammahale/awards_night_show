<?php
// Database Connection
require_once __DIR__ . '/config.php';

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
    <title>InCredit Awards 2025</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #07070a;
            --bg-elevated: rgba(18, 18, 24, 0.88);
            --gold: #d4af37;
            --gold-bright: #f5dc84;
            --gold-deep: #9f7c1f;
            --gold-soft: rgba(212, 175, 55, 0.14);
            --gold-border: rgba(212, 175, 55, 0.3);
            --text-primary: #f8f5ec;
            --text-muted: #9f9887;
            --danger: #e05252;
            --header-h: 70px;
            --dock-h: 78px;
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

        /* Ambient Gala Backdrop */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 50% 42%, rgba(212, 175, 55, 0.14) 0%, rgba(212, 175, 55, 0.03) 34%, transparent 62%),
                radial-gradient(circle at 12% 18%, rgba(212, 175, 55, 0.07) 0%, transparent 38%),
                radial-gradient(circle at 88% 82%, rgba(166, 124, 24, 0.08) 0%, transparent 40%),
                linear-gradient(180deg, #0b0b10 0%, #050507 100%);
            pointer-events: none;
            z-index: 0;
        }

        .ambient-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(212, 175, 55, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212, 175, 55, 0.025) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(circle at 50% 45%, #000 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(circle at 50% 45%, #000 0%, transparent 72%);
            pointer-events: none;
            z-index: 0;
        }

        /* Header */
        .app-header {
            position: relative;
            z-index: 20;
            height: var(--header-h);
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            padding: 0 28px;
            background: rgba(8, 8, 12, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.18);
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

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.55rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 0.4px;
            background: linear-gradient(120deg, #fff5d6 0%, var(--gold) 50%, var(--gold-bright) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            white-space: nowrap;
        }

        .header-subtitle {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2.2px;
            color: var(--text-muted);
            text-align: center;
            margin-top: -2px;
        }

        .progress-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--gold-soft);
            border: 1px solid var(--gold-border);
            font-size: 0.8rem;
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
            align-items: center;
            justify-content: center;
            padding: 16px 24px 8px;
        }

        .wheel-shell {
            position: relative;
            width: min(calc(100vh - var(--header-h) - var(--dock-h) - 34px), calc(100vw - 48px), 680px);
            height: min(calc(100vh - var(--header-h) - var(--dock-h) - 34px), calc(100vw - 48px), 680px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animated glowing ring ONLY (never rotates canvas or pointer!) */
        .wheel-halo {
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            background: conic-gradient(
                from 0deg,
                rgba(212, 175, 55, 0.95) 0deg,
                rgba(245, 220, 132, 0.25) 60deg,
                rgba(212, 175, 55, 0.08) 120deg,
                rgba(212, 175, 55, 0.95) 180deg,
                rgba(245, 220, 132, 0.25) 240deg,
                rgba(212, 175, 55, 0.08) 300deg,
                rgba(212, 175, 55, 0.95) 360deg
            );
            animation: spinHalo 14s linear infinite;
            box-shadow: 0 0 60px rgba(212, 175, 55, 0.22), 0 0 120px rgba(212, 175, 55, 0.08);
            z-index: 1;
        }

        .wheel-halo::after {
            content: "";
            position: absolute;
            inset: 5px;
            border-radius: 50%;
            background: #0a0a0e;
        }

        @keyframes spinHalo {
            to { transform: rotate(360deg); }
        }

        #canvas {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: block;
            box-shadow: inset 0 0 24px rgba(0, 0, 0, 0.85), 0 18px 48px rgba(0, 0, 0, 0.7);
        }

        /* Fixed Pointer at 12 o'clock with tick bounce */
        .pointer-wrap {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            transform-origin: 50% 10px;
            z-index: 15;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.8)) drop-shadow(0 0 12px rgba(224, 82, 82, 0.6));
            transition: transform 0.06s ease-out;
            pointer-events: none;
        }

        .pointer-wrap.tick {
            transform: translateX(-50%) rotate(-14deg);
        }

        .pointer-svg {
            width: 46px;
            height: 56px;
            display: block;
        }

        /* Center Hub SPIN Button */
        .center-hub {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 12;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            border: 3px solid var(--gold-bright);
            background: radial-gradient(circle at 35% 30%, #f7e191 0%, var(--gold) 52%, var(--gold-deep) 100%);
            color: #141006;
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 0.92rem;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow:
                0 0 0 6px rgba(10, 10, 14, 0.9),
                0 0 0 8px rgba(212, 175, 55, 0.45),
                0 10px 30px rgba(0, 0, 0, 0.7),
                0 0 32px rgba(212, 175, 55, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            outline: none !important;
        }

        .center-hub i {
            font-size: 1.15rem;
            margin-bottom: 2px;
        }

        .center-hub:hover:not(:disabled) {
            transform: translate(-50%, -50%) scale(1.07);
            filter: brightness(1.08);
            box-shadow:
                0 0 0 6px rgba(10, 10, 14, 0.9),
                0 0 0 9px rgba(245, 220, 132, 0.75),
                0 12px 34px rgba(0, 0, 0, 0.8),
                0 0 44px rgba(212, 175, 55, 0.65);
        }

        .center-hub:active:not(:disabled) {
            transform: translate(-50%, -50%) scale(0.96);
        }

        .center-hub:disabled {
            cursor: not-allowed;
            filter: grayscale(0.45) brightness(0.8);
        }

        .center-hub.pulse::after {
            content: "";
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            border: 2px solid rgba(245, 220, 132, 0.55);
            animation: hubPulse 2.2s ease-out infinite;
            pointer-events: none;
        }

        @keyframes hubPulse {
            0% { transform: scale(0.95); opacity: 0.9; }
            100% { transform: scale(1.38); opacity: 0; }
        }

        /* Empty / Completed Overlay */
        .empty-state {
            position: absolute;
            inset: 0;
            z-index: 16;
            border-radius: 50%;
            background: rgba(10, 10, 14, 0.94);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 36px;
            border: 2px solid var(--gold-border);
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
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.25);
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            color: var(--gold-bright);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 0.9rem;
            max-width: 280px;
            margin-bottom: 20px;
        }

        /* Bottom Action Dock */
        .action-dock {
            position: relative;
            z-index: 20;
            height: var(--dock-h);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            padding: 0 24px;
            background: linear-gradient(180deg, transparent 0%, rgba(5, 5, 8, 0.85) 100%);
        }

        .btn-gold-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            border-radius: 999px;
            padding: 13px 34px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #141006;
            background: linear-gradient(135deg, var(--gold-bright) 0%, var(--gold) 60%, #c19a24 100%);
            box-shadow: 0 8px 26px rgba(212, 175, 55, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.45);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .btn-gold-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(212, 175, 55, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
        }

        .btn-gold-primary:active:not(:disabled) { transform: translateY(0); }
        .btn-gold-primary:disabled { opacity: 0.5; cursor: not-allowed; }

        .shortcut-hint {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        .kbd {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text-primary);
            font-size: 0.72rem;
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

        .drawer-backdrop.open {
            opacity: 1;
            pointer-events: auto;
        }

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

        .drawer-close:hover {
            color: #fff;
            border-color: var(--gold-border);
            background: var(--gold-soft);
        }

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

        .hof-stat-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--gold-bright);
            line-height: 1.1;
        }

        .hof-stat-label {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .hof-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px 22px;
        }

        .hof-body::-webkit-scrollbar { width: 6px; }
        .hof-body::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.3); border-radius: 999px; }

        .hof-empty {
            text-align: center;
            padding: 48px 18px;
            color: var(--text-muted);
        }

        .hof-empty i {
            font-size: 2.2rem;
            color: rgba(212, 175, 55, 0.35);
            margin-bottom: 12px;
        }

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

        .winner-item:hover {
            background: var(--gold-soft);
            border-color: var(--gold);
            transform: translateX(-2px);
        }

        .winner-item-rank {
            width: 24px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--gold);
            text-align: center;
            flex-shrink: 0;
        }

        .winner-item-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
            background: #1a1a22;
            flex-shrink: 0;
        }

        .winner-item-meta { min-width: 0; flex: 1; }

        .winner-item-name {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .winner-item-award {
            font-size: 0.76rem;
            color: var(--gold-bright);
            opacity: 0.85;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hof-footer {
            padding: 16px 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            gap: 10px;
        }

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

        .btn-danger-soft:hover {
            background: rgba(224, 82, 82, 0.24);
            border-color: var(--danger);
            color: #fff;
        }

        /* Winner Spotlight Modal */
        .modal-backdrop.show { opacity: 0.86; background: #030305; }

        #winnerModal .modal-content {
            background: radial-gradient(circle at 20% 20%, rgba(212, 175, 55, 0.12), transparent 55%), #0c0c12;
            border: 1px solid var(--gold);
            border-radius: 26px;
            box-shadow: 0 0 0 1px rgba(212, 175, 55, 0.2), 0 30px 90px rgba(0, 0, 0, 0.85), 0 0 70px rgba(212, 175, 55, 0.18);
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

        .modal-close-btn:hover {
            background: var(--gold);
            color: #0b0b0e;
        }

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

        .winner-img, .winner-video {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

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

        .winner-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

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

        .btn-song:hover:not(:disabled) {
            background: var(--gold-soft);
            border-color: var(--gold);
        }

        .btn-song.playing {
            background: var(--gold);
            color: #141006;
            border-color: var(--gold-bright);
        }

        .btn-song:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .eq-bars {
            display: none;
            align-items: flex-end;
            gap: 2px;
            height: 14px;
        }

        .btn-song.playing .eq-bars { display: inline-flex; }

        .eq-bars span {
            width: 3px;
            background: #141006;
            border-radius: 2px;
            animation: eqBounce 0.7s ease-in-out infinite alternate;
        }
        .eq-bars span:nth-child(1) { height: 6px; animation-delay: 0s; }
        .eq-bars span:nth-child(2) { height: 14px; animation-delay: 0.2s; }
        .eq-bars span:nth-child(3) { height: 9px; animation-delay: 0.4s; }

        @keyframes eqBounce {
            from { transform: scaleY(0.35); }
            to { transform: scaleY(1); }
        }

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
            background: rgba(212, 175, 55, 0.07);
            border: 1px solid rgba(212, 175, 55, 0.32);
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

        /* Confirm Reset Modal */
        #resetModal .modal-content {
            background: #121218;
            border: 1px solid var(--gold-border);
            border-radius: 18px;
            color: var(--text-primary);
        }

        /* Toast notification */
        .app-toast {
            position: fixed;
            bottom: 92px;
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

        .app-toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (max-width: 991px) {
            .app-header {
                grid-template-columns: auto 1fr auto;
                padding: 0 14px;
            }
            .brand-title { font-size: 1.2rem; }
            .header-subtitle, .shortcut-hint, .btn-label { display: none; }
            .progress-pill { display: none; }
            .media-stage { height: 320px; margin-bottom: 22px; }
            .winner-name { text-align: center; }
            .winner-badge-wrap { text-align: center; }
            .winner-controls { justify-content: center; }
        }

        @media (max-width: 576px) {
            .center-hub { width: 72px; height: 72px; font-size: 0.72rem; }
            .center-hub i { font-size: 0.95rem; }
            .btn-gold-primary { padding: 12px 26px; font-size: 0.92rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .wheel-halo, .center-hub.pulse::after, .eq-bars span { animation: none; }
        }
    </style>
</head>
<body>
    <div class="ambient-grid"></div>

    <!-- Header -->
    <header class="app-header">
        <div class="brand-wrap">
            <img src="images/logo_transparent.png" alt="InCredit Logo" class="brand-logo" onerror="this.style.display='none'">
            <span class="progress-pill" id="progressPill">
                <span class="dot"></span>
                <span id="progressText">0 / 0 Awarded</span>
            </span>
        </div>

        <div>
            <h1 class="brand-title">InCredit Awards 2025</h1>
            <div class="header-subtitle">Annual Excellence Celebration</div>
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

    <!-- Main Wheel Stage -->
    <main class="stage">
        <div class="wheel-shell">
            <div class="wheel-halo"></div>

            <!-- Pointer stays fixed at 12 o'clock -->
            <div class="pointer-wrap" id="pointerWrap" aria-hidden="true">
                <svg class="pointer-svg" viewBox="0 0 46 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="ptrGrad" x1="23" y1="2" x2="23" y2="54" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#ff6b6b"/>
                            <stop offset="55%" stop-color="#d63031"/>
                            <stop offset="100%" stop-color="#8b1414"/>
                        </linearGradient>
                        <linearGradient id="ptrRim" x1="23" y1="0" x2="23" y2="56" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#f7e191"/>
                            <stop offset="100%" stop-color="#9f7c1f"/>
                        </linearGradient>
                    </defs>
                    <path d="M23 53L5 12C4.2 10.2 5.5 8 7.5 8H38.5C40.5 8 41.8 10.2 41 12L23 53Z" fill="url(#ptrGrad)" stroke="url(#ptrRim)" stroke-width="2.5"/>
                    <circle cx="23" cy="14" r="5" fill="#f7e191" stroke="#8b1414" stroke-width="1.5"/>
                </svg>
            </div>

            <canvas id="canvas" width="760" height="760"></canvas>

            <button class="center-hub pulse" id="centerSpinBtn" onclick="spinWheel()" aria-label="Spin the wheel">
                <i class="fas fa-play"></i>
                <span>Spin</span>
            </button>

            <div class="empty-state" id="emptyState">
                <div class="trophy-ring"><i class="fas fa-crown"></i></div>
                <h3 id="emptyStateTitle">All Awards Presented!</h3>
                <p id="emptyStateDesc">Every nominee has been crowned. You can review all winners in the Hall of Fame or start a fresh round.</p>
                <div class="d-flex" style="gap:10px;">
                    <button class="icon-btn gold-outline" onclick="toggleDrawer()"><i class="fas fa-trophy"></i> View Winners</button>
                    <button class="btn-gold-primary" style="padding:9px 20px; font-size:0.82rem;" onclick="openResetModal()"><i class="fas fa-redo"></i> Reset</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Bottom Action Dock -->
    <footer class="action-dock">
        <button class="btn-gold-primary" id="dockSpinBtn" onclick="spinWheel()">
            <i class="fas fa-sync-alt"></i>
            <span id="dockSpinLabel">Spin &amp; Reveal</span>
        </button>
        <div class="shortcut-hint">
            <span><span class="kbd">Space</span>Spin</span>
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
                                <span class="winner-badge-label"><i class="fas fa-crown"></i> Grand Winner</span>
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
                                    <i class="fas fa-sparkles fa-star"></i>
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
                <p class="small mb-4" style="color:var(--text-muted);">This clears the Hall of Fame from this browser and puts all nominees back on the wheel.</p>
                <div class="d-flex" style="gap:10px;">
                    <button type="button" class="icon-btn flex-fill" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-danger-soft flex-fill" style="height:38px;" onclick="confirmReset()">Reset</button>
                </div>
            </div>
        </div>
    </div>

    <div class="app-toast" id="appToast"></div>

    <audio id="tickSound" src="sounds/tick.mp3" preload="auto"></audio>
    <audio id="winSound" src="sounds/win.mp3" preload="auto"></audio>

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
        let isSpinning = false;
        let isModalOpen = false;
        let startAngle = 0;
        const employeeImages = {};

        const tickSound = document.getElementById('tickSound');
        const winSound = document.getElementById('winSound');
        const pointerWrap = document.getElementById('pointerWrap');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const CX = canvas.width / 2;
        const CY = canvas.height / 2;
        const OUTER_R = canvas.width / 2 - 14;

        // Slice palette: luxurious obsidian alternating with warm bronze-tinted charcoal
        const sliceColors = [
            '#121218',
            '#1e1a12',
            '#151822',
            '#201b14'
        ];

        // Preload images safely
        allEmployees.forEach(emp => {
            if (!emp.photo) return;
            const img = new Image();
            img.src = "images/" + encodeURIComponent(emp.photo).replace(/%2F/g, '/');
            img.onload = () => {
                employeeImages[normalizeId(emp.id)] = img;
                drawWheel();
            };
        });

        function refreshActive() {
            activeEmployees = allEmployees.filter(emp => !winnerIds.includes(normalizeId(emp.id)));
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        function showToast(msg) {
            const el = document.getElementById('appToast');
            el.textContent = msg;
            el.classList.add('show');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => el.classList.remove('show'), 2200);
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

            const emptyState = document.getElementById('emptyState');
            const centerBtn = document.getElementById('centerSpinBtn');
            const dockBtn = document.getElementById('dockSpinBtn');

            if (total === 0) {
                emptyState.classList.add('show');
                document.getElementById('emptyStateTitle').textContent = 'No Nominees Yet';
                document.getElementById('emptyStateDesc').textContent = 'Add award entries from the Manage panel to light up the wheel.';
                centerBtn.disabled = true;
                centerBtn.classList.remove('pulse');
                dockBtn.disabled = true;
            } else if (remaining === 0) {
                emptyState.classList.add('show');
                document.getElementById('emptyStateTitle').textContent = 'All Awards Presented!';
                document.getElementById('emptyStateDesc').textContent = 'Every nominee has been crowned. Review winners in the Hall of Fame or reset to start again.';
                centerBtn.disabled = true;
                centerBtn.classList.remove('pulse');
                dockBtn.disabled = true;
            } else {
                emptyState.classList.remove('show');
                centerBtn.disabled = isSpinning;
                dockBtn.disabled = isSpinning;
                centerBtn.classList.toggle('pulse', !isSpinning);
            }

            // Hall of Fame list
            const list = document.getElementById('winnersList');
            if (awarded === 0) {
                list.innerHTML = `
                    <div class="hof-empty">
                        <i class="fas fa-award d-block"></i>
                        <div class="font-weight-semibold mb-1" style="color:var(--text-primary);">No winners yet</div>
                        <div class="small">Spin the wheel to crown the first awardee.</div>
                    </div>`;
            } else {
                list.innerHTML = winnerIds.map((id, idx) => {
                    const emp = allEmployees.find(e => normalizeId(e.id) === id);
                    if (!emp) return '';
                    const photoSrc = emp.photo ? `images/${encodeURIComponent(emp.photo).replace(/%2F/g, '/')}` : '';
                    return `
                        <div class="winner-item" onclick="openWinnerInfo('${escapeHtml(id)}')">
                            <div class="winner-item-rank">#${idx + 1}</div>
                            <img src="${photoSrc}" alt="${escapeHtml(emp.name)}" class="winner-item-avatar" onerror="this.style.visibility='hidden'">
                            <div class="winner-item-meta">
                                <div class="winner-item-name">${escapeHtml(emp.name)}</div>
                                <div class="winner-item-award">${escapeHtml(emp.award_title || 'Award Winner')}</div>
                            </div>
                            <i class="fas fa-chevron-right" style="color:var(--text-muted); font-size:0.72rem;"></i>
                        </div>`;
                }).join('');
            }
        }

        function drawCoverImage(img, x, y, r) {
            const iw = img.naturalWidth || img.width;
            const ih = img.naturalHeight || img.height;
            if (!iw || !ih) return;
            const scale = Math.max((r * 2) / iw, (r * 2) / ih);
            const sw = (r * 2) / scale;
            const sh = (r * 2) / scale;
            const sx = (iw - sw) / 2;
            const sy = (ih - sh) / 2;
            ctx.drawImage(img, sx, sy, sw, sh, x - r, y - r, r * 2, r * 2);
        }

        function getInitials(name) {
            return String(name || '?').trim().split(/\s+/).slice(0, 2).map(p => p[0]).join('').toUpperCase();
        }

        function drawWheel() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            refreshActive();

            // Outer dark ring base
            ctx.beginPath();
            ctx.arc(CX, CY, OUTER_R + 10, 0, Math.PI * 2);
            ctx.fillStyle = '#09090d';
            ctx.fill();

            if (activeEmployees.length === 0) return;

            const n = activeEmployees.length;
            const sliceAngle = (2 * Math.PI) / n;

            // Dynamically scale avatar and text so high nominee counts never overlap
            const chordAtAvatar = 2 * (OUTER_R - 58) * Math.sin(sliceAngle / 2);
            const avatarR = Math.max(15, Math.min(34, chordAtAvatar * 0.42));
            const avatarDist = OUTER_R - avatarR - 18;
            const nameFontSize = n > 20 ? 12 : n > 14 ? 13.5 : n > 8 ? 15.5 : 17;
            const maxTextDist = avatarDist - avatarR - 12;

            activeEmployees.forEach((emp, i) => {
                const a0 = startAngle + i * sliceAngle;
                const a1 = a0 + sliceAngle;
                const mid = a0 + sliceAngle / 2;

                // Slice fill with subtle radial depth
                const grad = ctx.createRadialGradient(CX, CY, 45, CX, CY, OUTER_R);
                const base = sliceColors[i % sliceColors.length];
                grad.addColorStop(0, '#0a0a0e');
                grad.addColorStop(0.55, base);
                grad.addColorStop(1, i % 2 === 0 ? '#1c1912' : '#241f14');

                ctx.beginPath();
                ctx.moveTo(CX, CY);
                ctx.arc(CX, CY, OUTER_R, a0, a1);
                ctx.closePath();
                ctx.fillStyle = grad;
                ctx.fill();

                ctx.strokeStyle = 'rgba(212, 175, 55, 0.55)';
                ctx.lineWidth = 1.6;
                ctx.stroke();

                // Avatar & Name
                ctx.save();
                ctx.translate(CX, CY);
                ctx.rotate(mid);

                const img = employeeImages[normalizeId(emp.id)];
                if (n <= 32) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(avatarDist, 0, avatarR, 0, Math.PI * 2);
                    ctx.clip();
                    if (img) {
                        drawCoverImage(img, avatarDist, 0, avatarR);
                    } else {
                        ctx.fillStyle = '#262118';
                        ctx.fillRect(avatarDist - avatarR, -avatarR, avatarR * 2, avatarR * 2);
                        ctx.fillStyle = '#f5dc84';
                        ctx.font = `700 ${Math.max(10, avatarR * 0.6)}px Poppins`;
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(getInitials(emp.name), avatarDist, 1);
                    }
                    ctx.restore();

                    ctx.beginPath();
                    ctx.arc(avatarDist, 0, avatarR, 0, Math.PI * 2);
                    ctx.strokeStyle = '#d4af37';
                    ctx.lineWidth = 2;
                    ctx.stroke();
                }

                // First name label
                ctx.fillStyle = '#f8f5ec';
                ctx.font = `600 ${nameFontSize}px Poppins`;
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                ctx.shadowColor = 'rgba(0,0,0,0.85)';
                ctx.shadowBlur = 4;
                const firstName = String(emp.name || '').trim().split(/\s+/)[0];
                const truncated = firstName.length > 11 ? firstName.slice(0, 10) + '…' : firstName;
                ctx.fillText(truncated, n <= 32 ? maxTextDist : OUTER_R - 22, 0);
                ctx.restore();
            });

            // Metallic outer rim pegs
            for (let i = 0; i < n; i++) {
                const pegAngle = startAngle + i * sliceAngle;
                const px = CX + Math.cos(pegAngle) * OUTER_R;
                const py = CY + Math.sin(pegAngle) * OUTER_R;
                ctx.beginPath();
                ctx.arc(px, py, 4.5, 0, Math.PI * 2);
                ctx.fillStyle = '#f5dc84';
                ctx.fill();
                ctx.strokeStyle = '#6f5414';
                ctx.lineWidth = 1.2;
                ctx.stroke();
            }

            // Outer gold bezel ring
            ctx.beginPath();
            ctx.arc(CX, CY, OUTER_R, 0, Math.PI * 2);
            ctx.strokeStyle = '#d4af37';
            ctx.lineWidth = 4;
            ctx.stroke();

            // Subtle inner shadow ring behind hub
            ctx.beginPath();
            ctx.arc(CX, CY, 60, 0, Math.PI * 2);
            ctx.strokeStyle = 'rgba(212, 175, 55, 0.35)';
            ctx.lineWidth = 2;
            ctx.stroke();
        }

        function triggerTick() {
            pointerWrap.classList.add('tick');
            clearTimeout(window.__tickTimer);
            window.__tickTimer = setTimeout(() => pointerWrap.classList.remove('tick'), 70);

            if (!isMuted) {
                tickSound.currentTime = 0;
                tickSound.play().catch(() => {});
            }
        }

        function spinWheel() {
            if (isSpinning || isModalOpen) return;
            refreshActive();
            if (activeEmployees.length === 0) return;

            toggleDrawer(false);
            isSpinning = true;
            document.getElementById('centerSpinBtn').disabled = true;
            document.getElementById('centerSpinBtn').classList.remove('pulse');
            document.getElementById('dockSpinBtn').disabled = true;
            document.getElementById('dockSpinLabel').textContent = 'Spinning…';

            const n = activeEmployees.length;
            const sliceAngle = (2 * Math.PI) / n;

            // Smooth easing spin with guaranteed dramatic rotations
            const duration = 5600 + Math.random() * 1400;
            const extraSpins = (6 + Math.floor(Math.random() * 3)) * 2 * Math.PI;
            const randomOffset = Math.random() * 2 * Math.PI;
            const initialAngle = startAngle;
            const totalDelta = extraSpins + randomOffset;

            const startTime = performance.now();
            let lastSector = Math.floor(((1.5 * Math.PI - startAngle) % (2 * Math.PI) + 2 * Math.PI) % (2 * Math.PI) / sliceAngle);

            function easeOutQuint(t) {
                return 1 - Math.pow(1 - t, 5);
            }

            function animate(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                startAngle = initialAngle + totalDelta * easeOutQuint(progress);

                const currentSector = Math.floor((((1.5 * Math.PI - startAngle) % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI) / sliceAngle);
                if (currentSector !== lastSector) {
                    lastSector = currentSector;
                    triggerTick();
                }

                drawWheel();

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    isSpinning = false;
                    document.getElementById('dockSpinLabel').textContent = 'Spin & Reveal';
                    showWinner();
                }
            }

            requestAnimationFrame(animate);
        }

        function fireConfetti(intensity = 1) {
            if (typeof confetti !== 'function') return;
            const colors = ['#f5dc84', '#d4af37', '#ffffff', '#ff9f43'];
            confetti({
                particleCount: Math.round(160 * intensity),
                spread: 95,
                origin: { y: 0.52 },
                colors
            });
            setTimeout(() => {
                confetti({ particleCount: Math.round(80 * intensity), angle: 60, spread: 60, origin: { x: 0, y: 0.6 }, colors });
                confetti({ particleCount: Math.round(80 * intensity), angle: 120, spread: 60, origin: { x: 1, y: 0.6 }, colors });
            }, 220);
        }

        function showWinner() {
            tickSound.pause();
            tickSound.currentTime = 0;

            refreshActive();
            if (activeEmployees.length === 0) return;

            const n = activeEmployees.length;
            const sliceAngle = (2 * Math.PI) / n;
            const rel = (((1.5 * Math.PI - startAngle) % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
            const winnerIndex = Math.floor(rel / sliceAngle) % n;
            const winner = activeEmployees[winnerIndex];
            const wId = normalizeId(winner.id);

            if (!winnerIds.includes(wId)) {
                winnerIds.push(wId);
                localStorage.setItem('winners', JSON.stringify(winnerIds));
            }

            if (!isMuted) {
                winSound.currentTime = 0;
                winSound.play().catch(() => {});
            }

            updateUI();
            openWinnerInfo(wId);
            fireConfetti(1);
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
            document.getElementById('winnerAward').textContent = winner.award_title || 'Excellence Award';
            document.getElementById('winnerDesc').textContent = winner.description || 'Congratulations on this outstanding achievement!';

            const photoEl = document.getElementById('winnerPhoto');
            const videoEl = document.getElementById('winnerVideo');
            const blurBg = document.getElementById('mediaBlurBg');
            const photoUrl = winner.photo ? `images/${encodeURIComponent(winner.photo).replace(/%2F/g, '/')}` : '';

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

            // Song button handling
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
                winSound.pause();
                winSound.currentTime = 0;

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
                fireConfetti(0.75);
            };

            $('#winnerModal').modal('show');
        }

        function closeModal() {
            winnerMusic.pause();
            winnerMusic.currentTime = 0;
            setSongBtnPlaying(false);

            winSound.pause();
            winSound.currentTime = 0;

            const videoEl = document.getElementById('winnerVideo');
            videoEl.pause();
            videoEl.src = '';

            $('#winnerModal').modal('hide');
            isModalOpen = false;
            updateUI();
            drawWheel();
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
            drawWheel();
            showToast('All winners reset');
        }

        function toggleMute() {
            isMuted = !isMuted;
            winnerMusic.muted = isMuted;
            winSound.muted = isMuted;
            tickSound.muted = isMuted;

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
                document.documentElement.requestFullscreen().then(() => {
                    icon.className = 'fas fa-compress';
                }).catch(() => {});
            } else {
                document.exitFullscreen().then(() => {
                    icon.className = 'fas fa-expand';
                }).catch(() => {});
            }
        }

        document.addEventListener('fullscreenchange', () => {
            const icon = document.querySelector('#fullscreenBtn i');
            icon.className = document.fullscreenElement ? 'fas fa-compress' : 'fas fa-expand';
        });

        // Keyboard shortcuts for smooth live-event hosting
        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
            if (e.code === 'Space' && !isModalOpen) {
                e.preventDefault();
                spinWheel();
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

        // Reset song button icon when song ends naturally
        winnerMusic.addEventListener('ended', () => setSongBtnPlaying(false));

        $(document).ready(() => {
            updateUI();
            drawWheel();
        });
    </script>
</body>
</html>
