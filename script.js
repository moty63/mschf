const cursor = document.querySelector('.custom-cursor');

// --- 1. EGÉR MOZGÁS ÉS KATTINTÁS ---
document.addEventListener('mousemove', (e) => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';
});

document.addEventListener('mousedown', () => {
    cursor.style.transform = 'translate(-50%, -50%) scale(2) rotate(45deg)';
    cursor.style.background = '#f00';
});

document.addEventListener('mouseup', () => {
    cursor.style.transform = 'translate(-50%, -50%) scale(1) rotate(0deg)';
    cursor.style.background = '#ff0';
});

// --- 2. HÁTTÉR SZÖVEGEK (JAVÍTVA) ---
const bgTexts = ["SOLD OUT", "ERROR", "NOTHING", "VOID", "DATA LOSS", "404", "LIMIT REACHED", "DO NOT CLICK", "SYSTEM OVERLOAD"];

function createFloatingText() {
    const container = document.getElementById('bg-container');
    if(!container) return;

    const text = document.createElement('div');
    text.className = 'floating-bg-text';
    text.innerText = bgTexts[Math.floor(Math.random() * bgTexts.length)];
    
    const x = Math.random() * window.innerWidth;
    const y = Math.random() * window.innerHeight;
    const size = Math.random() * 4 + 1; 
    
    Object.assign(text.style, {
        left: x + 'px',
        top: y + 'px',
        fontSize: size + 'rem',
        position: 'fixed',
        zIndex: '-1',
        color: 'rgba(255, 255, 255, 0.1)',
        fontWeight: '900',
        pointerEvents: 'none',
        transition: 'opacity 1s'
    });

    container.appendChild(text);

    setTimeout(() => {
        text.style.opacity = "0";
        setTimeout(() => text.remove(), 1000);
    }, 2000);
}
setInterval(createFloatingText, 1000);

// --- 3. KAOTIKUS STICKY KÁRTYA ELFORGATÁS (ÖSSZEVONT ÉS JAVÍTOTT) ---
// Csak EGY eseménykezelőt használunk, hogy ne legyen konfliktus
document.querySelectorAll('.card').forEach(card => {
    let resetTimer; // Időzítő tárolása a kártyához

    card.addEventListener('mouseenter', () => {
        const angle = Math.random() * 6 + 1; 
        // 50% esély: balra (-) vagy jobbra (+)
        const finalAngle = Math.random() > 0.06 ? angle : -angle; 

        card.style.transition = 'transform 0.1s ease-out'; // Rövid átmenet a ránduláshoz
        card.style.transform = `rotate(${finalAngle}deg) scale(1.02)`;
        card.style.zIndex = '100';

        // Ha újra rávisszük az egeret, töröljük az előző visszaállító időzítőt
        clearTimeout(resetTimer);

        // 2 másodperc után visszaáll alaphelyzetbe
        resetTimer = setTimeout(() => {
            card.style.transition = 'transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            card.style.transform = 'rotate(0deg) scale(1)';
            card.style.zIndex = '10';
        }, 2000);
    });
});

// --- 4. KOSÁR FIX (Ha gomb van a kártyán belül) ---
// Ez biztosítja, hogy a kattintás átmenjen a kosárba tételhez
document.querySelectorAll('form, button, a').forEach(elem => {
    elem.addEventListener('mouseenter', () => {
        cursor.style.background = '#0f0'; // Zöldre vált, ha kattintható elem felett van
        cursor.style.scale = '0.5';
    });
    elem.addEventListener('mouseleave', () => {
        cursor.style.background = '#ff0';
        cursor.style.scale = '1';
    });
});