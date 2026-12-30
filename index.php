<?php
// Database Connection
require_once __DIR__ . '/config.php';

$query = "SELECT * FROM employee_awards";
$result = $conn->query($query);
$employees = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) { $employees[] = $row; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InCredit Awards 2025 - Professional Edition</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #d4af37; --dark: #0a0a0a; }
        body { background: #000; color: white; font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; margin: 0; }
        
        /* Layout Structure */
        .page-container { display: flex; height: calc(100vh - 70px); width: 100vw; }
        .wheel-section { flex: 1.5; display: flex; justify-content: center; align-items: center; position: relative; padding: 20px; }
        .controls-section { flex: 1; background: rgba(255,255,255,0.05); padding: 30px; border-left: 2px solid rgba(212, 175, 55, 0.2); overflow-y: auto; }

        .header-brand { height: 70px; display: flex; justify-content: space-between; align-items: center; padding: 0 40px; background: #000; border-bottom: 1px solid rgba(212, 175, 55, 0.3); }
        .logo-box img { height: 50px; filter: drop-shadow(0 0 8px var(--gold)); }

        /* Big Wheel UI */
        #canvasContainer { 
            position: relative; 
            width: 85vh; height: 85vh; /* Responsive to screen height */
            max-width: 700px; max-height: 700px; 
            border-radius: 50%; padding: 10px; 
            background: conic-gradient(from 0deg, var(--gold), transparent, var(--gold)); 
            animation: rotateBorder 10s linear infinite; 
            box-shadow: 0 0 50px rgba(212, 175, 55, 0.2);
        }
        @keyframes rotateBorder { to { transform: rotate(360deg); } }
        #canvas { width: 100%; height: 100%; border-radius: 50%; background: #000; }
        #pointer { position: absolute; top: -15px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 20px solid transparent; border-right: 20px solid transparent; border-top: 40px solid #ff0000; z-index: 100; filter: drop-shadow(0 0 10px #ff0000); }

        /* Buttons */
        .spin-btn { width: 100%; background: linear-gradient(135deg, var(--gold), #f1c40f); border: none; color: #000; font-weight: 800; font-size: 1.5rem; border-radius: 10px; padding: 20px; cursor: pointer; transition: 0.3s; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4); }
        .spin-btn:hover { transform: scale(1.02); }
        .action-btn { background: rgba(255,255,255,0.1); border: 1px solid var(--gold); color: var(--gold); border-radius: 5px; padding: 8px 20px; transition: 0.3s; }

        /* Winner List UI */
        #winnersListContainer { margin-top: 30px; }
        .winner-badge { display: block; padding: 12px 20px; background: rgba(212, 175, 55, 0.1); border: 1px solid var(--gold); color: #fff; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; cursor: pointer; }
        .winner-badge:hover { background: var(--gold); color: #000; font-weight: bold; }

        /* Modal UI */
        .modal-content { background: #050505; border: 3px solid var(--gold); border-radius: 30px; color: white; }
        .winner-box {     border: 5px solid var(--gold); 
                    border-radius: 20px; 
                    overflow: hidden; 
                    height: 500px; 
                    background: #111; /* Dark background for empty spaces if photo is portrait */
                    box-shadow: 0 0 40px rgba(212, 175, 55, 0.5); 
                    display: flex;
                    justify-content: center;
                    align-items: center;
                }
        .winner-img, .winner-video { 
                width: 100%; 
                height: 100%; 
                /* Changed from cover to contain to see the FULL photo without cropping */
                object-fit: contain; 
                /* This ensures high quality rendering */
                image-rendering: auto;
            }
        .emp-name { font-family: 'Playfair Display', serif; font-size: 3.5rem; color: #fff; text-shadow: 0 0 15px var(--gold); }
        .award-info-hidden { display: none; opacity: 0; transform: translateY(30px); transition: 0.8s; }
        .award-info-visible { display: block !important; opacity: 1; transform: translateY(0); }
        .winner-box::after {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            box-shadow: inset 0 0 50px rgba(0,0,0,0.8); /* Adds a professional vignette */
            pointer-events: none;
        }


/* Sidebar को छुपाने के लिए मुख्य स्टाइल */
.controls-section {
    position: fixed; /* इसे फिक्स रखें */
    right: -400px;  /* इसकी चौड़ाई के बराबर नेगेटिव वैल्यू ताकि यह छुप जाए */
    top: 70px;
    width: 400px;
    height: calc(100vh - 70px);
    background: rgba(15, 15, 15, 0.95);
    z-index: 1000;
    transition: all 0.5s ease-in-out; /* स्मूथ एनिमेशन के लिए */
    box-shadow: -10px 0 30px rgba(0,0,0,0.5);
}

/* जब 'active' क्लास जुड़ी हो, तब इसे दिखाएँ */
.controls-section.active {
    right: 0;
}

/* टॉगल बटन का स्टाइल */
#sidebarToggle {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1001;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--gold);
    color: #000;
    border: none;
    font-size: 1.5rem;
    box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
    cursor: pointer;
}


        @media (max-width: 1024px) {
            .page-container { flex-direction: column; overflow-y: auto; }
            .wheel-section { height: 500px; flex: none; }
            #canvasContainer { width: 450px; height: 450px; }
        }
    </style>
</head>
<body>

    <div class="header-brand">
        <div class="logo-box"><img src="images/logo_transparent.png" alt="Logo"></div>
        <h2 style="font-family:'Playfair Display'; margin:0; color:var(--gold);">InCredit Awards 2025</h2>
        <div>
            <button id="muteBtn" class="action-btn" onclick="toggleMute()"><i class="fas fa-volume-up"></i> Sound On</button>
        </div>
    </div>

    <div class="page-container">
        <div class="wheel-section">
            <div id="canvasContainer">
                <div id="pointer"></div>
                <canvas id="canvas" width="700" height="700"></canvas>
            </div>
        </div>

       <button id="sidebarToggle" onclick="toggleSidebar()">
            <i class="fas fa-list"></i>
        </button>
        
        <div class="controls-section" id="sidebar">
            <button class="btn btn-sm btn-outline-danger mb-3" onclick="toggleSidebar()">Close ×</button>
    
            <button class="spin-btn" id="spinBtn" onclick="spinWheel()">SPIN & REVEAL</button>
            
            <div class="d-flex justify-content-between">
                <a href="admin.php" class="action-btn" style="text-decoration:none;"><i class="fas fa-cog"></i> Manage Awards</a>
                <button class="action-btn" onclick="resetWinners()"><i class="fas fa-sync"></i> Reset All</button>
            </div>

            <div id="winnersListContainer">
                <h4 style="color:var(--gold); border-bottom: 1px solid var(--gold); padding-bottom: 10px;">
                    <i class="fas fa-trophy"></i> Hall of Fame
                </h4>
                <div id="winnersList" class="mt-3"></div>
            </div>
        </div>
    </div>

<div class="modal fade" id="winnerModal" data-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" style="position:relative;">
            <button type="button" class="close" onclick="closeModal()" style="position: absolute; right: 25px; top: 20px; color: var(--gold); font-size: 2rem; z-index: 1051; opacity: 1; outline: none;">
                <span aria-hidden="true">&times;</span>
            </button>
            
            <div class="modal-body p-5">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="winner-box">
                            <video id="winnerVideo" class="winner-video d-none" loop></video>
                            <img src="" id="winnerPhoto" class="winner-img d-none">
                        </div>
                    </div>
                    <div class="col-lg-6 text-center text-lg-left pl-lg-5">
                        <span class="badge badge-warning p-2 px-3 mb-3">GRAND WINNER</span>
                        <div id="winnerName" class="emp-name mb-4"></div>
                        
                        <div class="mb-4">
                            <button id="musicToggleBtn" class="btn btn-outline-warning btn-lg px-4 mr-2" style="border-radius:50px;">
                                <i class="fas fa-play"></i> PLAY WINNER SONG
                            </button>
                            <button id="revealAwardBtn" class="btn btn-warning btn-lg px-4" style="border-radius:50px; font-weight:bold;">
                                <i class="fas fa-eye"></i> REVEAL AWARD
                            </button>
                        </div>

                        <div id="hiddenAwardInfo" class="award-info-hidden">
                            <div id="winnerAward" style="color:var(--gold); font-size:2.2rem; font-weight:700;"></div>
                            <hr style="border-color: rgba(212,175,55,0.4)">
                            <p id="winnerDesc" style="font-size: 1.2rem; opacity: 0.9; border-left: 4px solid var(--gold); padding-left: 20px;"></p>
                            <button class="btn btn-warning btn-lg btn-block mt-5" style="font-weight:700;" onclick="closeModal()">CONTINUE EVENT</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <audio id="tickSound" src="sounds/tick.mp3" preload="auto"></audio>
    <audio id="winSound" src="sounds/win.mp3" preload="auto"></audio>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.4.0/dist/confetti.browser.min.js"></script>

    <script>
        const allEmployees = <?php echo json_encode($employees); ?>;
        let winnerIds = JSON.parse(localStorage.getItem('winners')) || [];
        let activeEmployees = allEmployees.filter(emp => !winnerIds.includes(emp.id));
        let winnerMusic = new Audio();
        let isMuted = false;
        let isSpinning = false;
        let startAngle = 0;
        const employeeImages = {};

        const tickSound = document.getElementById('tickSound');
        const winSound = document.getElementById('winSound');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');

        // Preload Images
        allEmployees.forEach(emp => {
            const img = new Image(); img.src = "images/" + emp.photo;
            img.onload = () => { employeeImages[emp.id] = img; drawWheel(); };
        });

        $(document).ready(() => {
            updateWinnersUI();
            drawWheel();
        });

        function updateWinnersUI() {
            const list = $("#winnersList");
            list.empty();
            winnerIds.forEach(id => {
                const emp = allEmployees.find(e => e.id == id);
                if(emp) list.append(`<div class="winner-badge" onclick="openWinnerInfo('${emp.id}')"><i class="fas fa-star text-warning"></i> ${emp.name}</div>`);
            });
        }

        function drawWheel() {
            ctx.clearRect(0, 0, 700, 700);
            // Refresh the list of people still in the game
            activeEmployees = allEmployees.filter(emp => !winnerIds.includes(emp.id));
        
            if (activeEmployees.length === 0) {
                ctx.fillStyle = "white"; ctx.textAlign = "center"; ctx.font = "30px Poppins";
                ctx.fillText("All Awards Completed!", 350, 350); return;
            }
            const angle = (2 * Math.PI) / activeEmployees.length;
            activeEmployees.forEach((emp, i) => {
                const currentAngle = startAngle + i * angle;
                ctx.beginPath(); ctx.fillStyle = i % 2 == 0 ? '#111' : '#1a1a1a';
                ctx.moveTo(350, 350); ctx.arc(350, 350, 350, currentAngle, currentAngle + angle); ctx.fill();
                ctx.strokeStyle = '#d4af37'; ctx.lineWidth = 2; ctx.stroke();
                
                ctx.save(); ctx.translate(350, 350); ctx.rotate(currentAngle + angle / 2);
                if (employeeImages[emp.id]) {
                    ctx.save(); ctx.beginPath(); ctx.arc(260, 0, 40, 0, Math.PI * 2); ctx.clip();
                    ctx.drawImage(employeeImages[emp.id], 220, -40, 80, 80); ctx.restore();
                }
                ctx.fillStyle = "#fff"; ctx.font = "600 16px Poppins"; ctx.textAlign = "right";
                ctx.fillText(emp.name.split(' ')[0], 210, 8);
                ctx.restore();
            });
        }

function spinWheel() {
    if (isSpinning || activeEmployees.length === 0) return;
    isSpinning = true;
    let rotationVelocity = Math.random() * 0.3 + 0.5;
    let lastTickAngle = 0; // Track angle for tick sound

    function animate() {
        startAngle += rotationVelocity;
        rotationVelocity *= 0.991; // Slightly slower friction for longer spin

        // --- TICK SOUND LOGIC ---
        const angleSize = (2 * Math.PI) / activeEmployees.length;
        if (Math.abs(startAngle - lastTickAngle) > angleSize) {
            if(!isMuted) {
                tickSound.currentTime = 0;
                tickSound.play().catch(() => {}); // Play tick sound
            }
            lastTickAngle = startAngle;
        }

        drawWheel();

        if (rotationVelocity > 0.002) {
            requestAnimationFrame(animate);
        } else {
            isSpinning = false;
            showWinner();
        }
    }
    animate();
}

function showWinner() {
    
    tickSound.pause(); 
    tickSound.currentTime = 0;
    
    // Re-calculate based on current active list
    const angle = (2 * Math.PI) / activeEmployees.length;
    let relativeAngle = (1.5 * Math.PI) - (startAngle % (2 * Math.PI));
    while (relativeAngle < 0) relativeAngle += 2 * Math.PI;
    
    const winnerIndex = Math.floor(relativeAngle / angle);
    const winner = activeEmployees[winnerIndex];

    if(!winnerIds.includes(winner.id)) {
        winnerIds.push(winner.id);
        localStorage.setItem('winners', JSON.stringify(winnerIds));
    }
    
    if(!isMuted) {
        winSound.currentTime = 0;
        winSound.play();
    }
    
    updateWinnersUI();
    openWinnerInfo(winner.id);
    confetti({ particleCount: 300, spread: 100, origin: { y: 0.5 } });
}

        function openWinnerInfo(empId) {
            const winner = allEmployees.find(e => e.id == empId);
            $("#hiddenAwardInfo").removeClass("award-info-visible");
            $("#revealAwardBtn").show();
            $("#winnerName").text(winner.name);
            $("#winnerAward").text(winner.award_title);
            $("#winnerDesc").text(winner.description);
            
            if (winner.video_url) {
                const v = document.getElementById('winnerVideo');
                v.src = "videos/" + winner.video_url;
                $(v).removeClass("d-none"); $("#winnerPhoto").addClass("d-none");
                v.play();
            } else {
                $("#winnerPhoto").attr("src", "images/" + winner.photo).removeClass("d-none");
                $("#winnerVideo").addClass("d-none");
            }

            // Music Logic Fixed
            $("#musicToggleBtn").off('click').on('click', function() {
                // IMPORTANT: Stop Win Sound First
                winSound.pause(); 
                winSound.currentTime = 0;

                if (winnerMusic.paused) {
                    winnerMusic.src = "songs/" + winner.song_url;
                    winnerMusic.play();
                    $(this).html('<i class="fas fa-pause"></i> PAUSE SONG').addClass('btn-warning').removeClass('btn-outline-warning');
                } else {
                    winnerMusic.pause();
                    $(this).html('<i class="fas fa-play"></i> PLAY WINNER SONG').removeClass('btn-warning').addClass('btn-outline-warning');
                }
            });

            $("#revealAwardBtn").off('click').on('click', function() {
                $(this).fadeOut(300, () => { $("#hiddenAwardInfo").addClass("award-info-visible"); });
            });

            $('#winnerModal').modal('show');
        }

        function closeModal() {
            winnerMusic.pause(); winnerMusic.currentTime = 0;
            winSound.pause(); winSound.currentTime = 0;
            $("#musicToggleBtn").html('<i class="fas fa-play"></i> PLAY WINNER SONG').removeClass('btn-warning').addClass('btn-outline-warning');
            document.getElementById('winnerVideo').pause();
            $('#winnerModal').modal('hide');
            activeEmployees = allEmployees.filter(emp => !winnerIds.includes(emp.id));
            drawWheel();
        }

        function resetWinners() {
            if(confirm("Are you sure you want to reset all data?")) {
                localStorage.removeItem('winners');
                location.reload();
            }
        }

        function toggleMute() {
            isMuted = !isMuted;
            $("#muteBtn").html(isMuted ? '<i class="fas fa-volume-mute"></i> Muted' : '<i class="fas fa-volume-up"></i> Sound On');
            winnerMusic.muted = isMuted;
            winSound.muted = isMuted;
            tickSound.muted = isMuted;
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            
            // 'active' क्लास को टॉगल करें
            sidebar.classList.toggle('active');
            
            // बटन का आइकॉन बदलें (Optional)
            if (sidebar.classList.contains('active')) {
                toggleBtn.innerHTML = '<i class="fas fa-times"></i>';
            } else {
                toggleBtn.innerHTML = '<i class="fas fa-list"></i>';
            }
        }
        
    </script>
</body>
</html>