<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Boss Tracker</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --container-bg: rgba(30, 41, 59, 0.7);
            --card-bg: rgba(30, 41, 59, 0.5);
            --text-color: #e2e8f0;
            --accent-color: #38bdf8;
            --hover-color: #7dd3fc;
            --killed-color: #475569;
            --danger-color: #ef4444;
            --danger-hover: #b91c1c;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #1e293b, var(--bg-color)) no-repeat center center fixed;
            color: var(--text-color);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .tracker-container {
            background-color: var(--container-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 900px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        h1 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 40px;
            font-size: 3em;
            font-weight: 800;
            background: linear-gradient(135deg, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 10px 30px rgba(56, 189, 248, 0.2);
            letter-spacing: -1px;
        }

        .channel-list {
            display: grid;
            gap: 20px;
        }

        .channel-row {
            display: flex;
            align-items: center;
            background-color: var(--card-bg);
            padding: 20px 30px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.02);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
        }

        .channel-row:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            border-color: rgba(56, 189, 248, 0.3);
        }

        .channel-name {
            font-size: 1.8em;
            font-weight: 800;
            width: 100px;
            flex-shrink: 0;
            color: var(--accent-color);
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .boss-list {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .boss-icon-container {
            position: relative;
            cursor: pointer;
            border-radius: 12px;
            padding: 5px;
            background: rgba(255, 255, 255, 0.03);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .boss-icon-container::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 12px;
            box-shadow: inset 0 0 0 2px transparent;
            transition: box-shadow 0.3s ease;
            pointer-events: none;
            z-index: 10;
        }

        .boss-icon-container img {
            width: 65px;
            height: 65px;
            border-radius: 8px;
            object-fit: contain;
            display: block;
            transition: all 0.4s ease;
            box-shadow: 0 8px 16px rgba(0,0,0,0.4);
            background: #0f172a;
        }

        /* Hover effect */
        .boss-icon-container:not(.killed):hover {
            transform: scale(1.1) translateY(-5px);
            background: rgba(56, 189, 248, 0.1);
        }

        .boss-icon-container:not(.killed):hover::before {
            box-shadow: inset 0 0 0 2px var(--hover-color);
        }

        /* Tooltip */
        .boss-icon-container::after {
            content: attr(data-title);
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            background: rgba(15, 23, 42, 0.95);
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 20;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 15px rgba(0,0,0,0.5);
            pointer-events: none;
        }

        .boss-icon-container:hover::after {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* Killed state */
        .boss-icon-container.killed img {
            filter: grayscale(100%) opacity(0.3) blur(1px);
            box-shadow: none;
        }

        .boss-icon-container.killed {
            background: rgba(0, 0, 0, 0.2);
            transform: scale(0.95);
        }

        .boss-cross {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 45px;
            height: 45px;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: none;
            z-index: 15;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .boss-cross::before, .boss-cross::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 5px;
            background-color: var(--danger-color);
            border-radius: 3px;
            box-shadow: 0 0 12px rgba(239, 68, 68, 0.9);
        }

        .boss-cross::before { transform: rotate(45deg); }
        .boss-cross::after { transform: rotate(-45deg); }

        .boss-icon-container.killed .boss-cross {
            transform: translate(-50%, -50%) scale(1);
            opacity: 0.9;
        }
        
        .reset-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 50px auto 0;
            padding: 16px 36px;
            background: linear-gradient(135deg, var(--danger-color), var(--danger-hover));
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 1.25em;
            font-weight: 800;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .reset-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.5);
        }

        .reset-btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 768px) {
            .channel-row {
                flex-direction: column;
                align-items: center;
                gap: 20px;
                text-align: center;
            }
            .channel-name {
                width: auto;
                font-size: 2.2em;
            }
            .boss-list {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="tracker-container">
    <h1>Boss Tracker</h1>
    
    <div class="channel-list">
        @for ($i = 1; $i <= 8; $i++)
            <div class="channel-row">
                <div class="channel-name">CH{{ $i }}</div>
                <div class="boss-list">
                    @foreach ($images as $image)
                        @php
                            // Czysta nazwa bossa do tooltipa
                            $bossName = str_replace(['.png', '_', '375px-'], ['', ' ', ''], $image);
                        @endphp
                        <div class="boss-icon-container" 
                             data-ch="CH{{ $i }}" 
                             data-boss="{{ $image }}" 
                             data-title="{{ $bossName }}"
                             onclick="toggleBoss(this)">
                            <img src="{{ asset('images/' . $image) }}" alt="{{ $bossName }}">
                            <div class="boss-cross"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endfor
    </div>

    <button class="reset-btn" onclick="resetAll()">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
            <path d="M3 3v5h5"></path>
        </svg>
        Zresetuj Wszystko
    </button>
</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Inicjalny stan z bazy danych
    const state = @json($killedBosses ?? []);

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.boss-icon-container').forEach(container => {
            const ch = container.getAttribute('data-ch');
            const boss = container.getAttribute('data-boss');
            const key = `${ch}-${boss}`;
            
            if (state[key]) {
                container.classList.add('killed');
            }
        });
    });

    window.toggleBoss = async function(element) {
        // Efekt kliknięcia
        element.style.transform = 'scale(0.9)';
        setTimeout(() => {
            element.style.transform = '';
        }, 150);

        const ch = element.getAttribute('data-ch');
        const boss = element.getAttribute('data-boss');
        
        // Optymistyczna aktualizacja UI (żeby było szybkie mimo laga sieci)
        element.classList.toggle('killed');
        
        try {
            const response = await fetch('/api/toggle-boss', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    channel: ch,
                    boss: boss
                })
            });

            if (!response.ok) {
                // Jeśli błąd serwera, cofnij UI
                element.classList.toggle('killed');
                alert('Błąd aktualizacji stanu bossa. Upewnij się, że połączenie z Internetem i Bazą Danych działa.');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            element.classList.toggle('killed'); // cofnij w razie padu sieci
        }
    }

    window.resetAll = async function() {
        if (confirm('Czy na pewno chcesz usunąć wszystkie oznaczenia zabitych bossów z bazy danych? Zmieni to stan u wszystkich użytkowników.')) {
            try {
                const response = await fetch('/api/reset-bosses', {
                    method: 'POST', // Uzywamy POST, bo metoda web.php ma przypisane POST dla tego endpointu (możemy użyć POST)
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                if (response.ok) {
                    document.querySelectorAll('.boss-icon-container').forEach(container => {
                        const wasKilled = container.classList.contains('killed');
                        container.classList.remove('killed');
                        
                        if (wasKilled) {
                            container.style.opacity = '0.5';
                            setTimeout(() => {
                                container.style.opacity = '1';
                            }, 150);
                        }
                    });
                } else {
                    alert('Nie udało się zresetować bazy danych.');
                }
            } catch (error) {
                console.error('Reset error:', error);
                alert('Błąd sieci - nie udało się połączyć z serwerem.');
            }
        }
    }
</script>

</body>
</html>
