<?php
$jsonData = file_get_contents('https://emo.lv/weather-api/forecast/?city=cesis,latvia');

$weatherData = json_decode($jsonData, true);
include "connect.php";
$sql = "SELECT id, name, surname, phone_num, user_id FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch all rows as an associative array
    $users = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $users = [];
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index1.css">
</head>
<body id="body">
    <div class="tabula" id="tabula">
        <div class="div1"> 
            <div class="reveal-container">
                <img src="vtdt.jpg" alt="Hidden Scenery" class="hidden-img">
                
                <div class="sliding-box">
                  <span>Hover to Reveal</span>
                </div>
              </div>
        </div>
        <div class="div2">
            <div class="confetti-container">
            <canvas id="confetti-canvas"></canvas>
            <script>
            const canvas = document.getElementById('confetti-canvas');
const ctx = canvas.getContext('2d');
const container = canvas.parentElement;

let particles = [];
const colorChoices = ['#ff4757', '#2ed573', '#1e90ff', '#ffa502'];

// This ensures the canvas resolution matches the DIV's size exactly
const resizeObserver = new ResizeObserver(() => {
    canvas.width = container.clientWidth;
    canvas.height = container.clientHeight;
});
resizeObserver.observe(container);

class Particle {
    constructor() {
        this.reset(true);
    }

    reset(initial = false) {
        this.x = Math.random() * canvas.width;
        this.y = initial ? Math.random() * canvas.height : -20;
        this.size = Math.random() * 5 + 3;
        this.color = colorChoices[Math.floor(Math.random() * colorChoices.length)];
        this.speedY = Math.random() * 1.5 + 0.5; // Slightly slower for smaller containers
        this.speedX = Math.random() * 1 - 0.5;
        this.rotation = Math.random() * 360;
        this.rotationSpeed = Math.random() * 4 - 2;
    }

    update() {
        this.y += this.speedY;
        this.x += this.speedX;
        this.rotation += this.rotationSpeed;

        if (this.y > canvas.height) this.reset();
    }

    draw() {
        ctx.save();
        ctx.translate(this.x, this.y);
        ctx.rotate((this.rotation * Math.PI) / 180);
        ctx.fillStyle = this.color;
        ctx.fillRect(-this.size / 2, -this.size / 2, this.size, this.size);
        ctx.restore();
    }
}

// Initialize particles
for (let i = 0; i < 100; i++) {
    particles.push(new Particle());
}

function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => {
        p.update();
        p.draw();
    });
    requestAnimationFrame(animate);
}

animate();
</script>
            </div>
        </div>
        <div class="div3"> 
            <button onclick="toggleSpin()" class="button_spin" id="tabula">Spin me!</button>
            <script>
               
                    let isSpun = false;

        function toggleSpin() {
            const body = document.getElementById("body");

            if (!isSpun) {
                // First click: Spin to 360
                body.style.transform = "rotate(360deg)";
                isSpun = true;
            } else {
                // Second click: Spin back to 0
                body.style.transform = "rotate(0deg)";
                isSpun = false;
            }
        }
                
            </script>

        </div>
        <div class="div4"> 
            <div class="container">
                <div class="bubble" id="bubble"></div>
              </div>
        </div>
        <div class="div5">
        <div>
            <div><a class="link1" href="https://www.youtube.com/" target="_blank">youtube</a></div> <br>
            <div><a class="link2" href="https://www.1a.lv/" target="_blank">1a</a> </div> <br>
            <div><a class="link3" href="https://www.e-klase.lv/" target="_blank">e-klase</a> </div> <br>
        </div>
        </div>
        <div class="div6">
            <?php 
            $currentHour = (int)date('G');

            // Determine which period we are in
            if ($currentHour >= 6 && $currentHour < 12) {
                $period = 'morn';
                $label = ' pa rītu';
            } elseif ($currentHour >= 12 && $currentHour < 18) {
                $period = 'dienu';
                $label = ' pa dienu';
            } elseif ($currentHour >= 18 && $currentHour < 24) {
                $period = 'vakaru';
                $label = ' pa vakaru';
            } else {
                // 00:00 to 05:59
                $period = 'night';
                $label = ' pa nakti';
            }
            
            $temp = $weatherData['list'][0]['temp'][$period];
            ?>
            <div class=temp_box>
            <div class="location"><h1><?php echo $weatherData['city']['country'] . ', ' . $weatherData['city']['name']; ?></h1></div>
            <div class="temp"><p style="color:red;"><?php echo " Šobrid temperatūra $label: " . $temp; ?>°C</div></p>
            <div class="message"><p style="color:red;"><?php echo "Laika apstākļi: " . $weatherData['list'][0]['weather'][0]['main'] . "-" . $weatherData['list'][0]['weather'][0]['description'];?></p></div>

            </div>
        </div>
        <div class="div7">
        <form action="insert.php" method="POST">
            <input type="text" name="name" placeholder="vards" required><br>
            <input type="text" name="surname" placeholder="uzvards" required><br>
            <input type="text" name="phone_num" placeholder="tel num" required><br>
            <input type="text" name="user_id" placeholder="personas kods" required><br>
            <button type="submit" name="submit">Register</button>
        </form>
        </div>
        <div class="div8">
            <form action="edit.php"  method="post">
            <select name="users" id="users">
            <?php
            foreach($users as $user){
                echo "<option value=" . $user["id"] . ">" . $user['name'] . "</option>";
            }
            ?>
            </select>
            <button>edit</button>
            </form>
        </div>
        <div class="div9"> 
        <form action="delete.php"  method="post">
            <p>Delete User:</p>
            <select name="users_delete" id="users">
            <?php
            foreach($users as $user){
                echo "<option value=" . $user["id"] . ">" . $user['name'] . "</option>";
            }
            ?>
            </select>
            <br>
            <button>Delete</button>
            </form>
        </div>
    </div>
</body>
</html>