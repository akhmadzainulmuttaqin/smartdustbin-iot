document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-device-monitor]').forEach(panel => {
        const connection = panel.querySelector('[data-monitor-connection]');
        const refresh = panel.querySelector('[data-monitor-refresh]');
        const cards = new Map([...panel.querySelectorAll('[data-device-id]')].map(card => [String(card.dataset.deviceId), card]));
        let busy = false;
        async function update() {
            if (busy || document.hidden) return;
            busy = true;
            refresh.disabled = true;
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 10000);
            try {
                const response = await fetch('/api/sensor/devices/live', {headers: {'Accept': 'application/json'}, signal: controller.signal});
                if (!response.ok) throw new Error('Unable to load readings');
                const payload = await response.json();
                if (!payload.success || !Array.isArray(payload.data)) throw new Error('Invalid readings');
                const present = new Set();
                payload.data.forEach(device => {
                    const card = cards.get(String(device.id));
                    if (!card) return;
                    present.add(String(device.id));
                    const level = Math.max(0, Math.min(100, Math.round(Number(device.capacity) || 0)));
                    card.dataset.level = level >= 80 ? 'full' : level >= 50 ? 'filling' : 'normal';
                    card.dataset.state = device.status;
                    const labels = {active: 'Online', inactive: 'Inactive', offline: 'Offline', maintenance: 'Maintenance'};
                    card.querySelector('[data-device-status]').textContent = labels[device.status] || 'Unknown';
                    card.querySelector('[data-device-level]').replaceChildren(document.createTextNode(String(level)), Object.assign(document.createElement('small'), {textContent: '%'}));
                    card.querySelector('[data-bin-fill]').style.height = `${level}%`;
                    const bar = card.querySelector('[role="progressbar"]');
                    bar.setAttribute('aria-valuenow', level);
                    bar.firstElementChild.style.width = `${level}%`;
                    card.querySelector('[data-level-note]').textContent = level >= 80 ? 'Ready for collection' : level >= 50 ? 'Filling up' : 'Plenty of space';
                    card.querySelector('[data-device-seen]').textContent = device.last_seen === 'Never' ? 'No reading yet' : `${device.last_seen} ago`;
                });
                cards.forEach((card, id) => { if (!present.has(id)) { card.dataset.state = 'offline'; card.querySelector('[data-device-status]').textContent = 'Unavailable'; } });
                connection.dataset.state = 'live';
                connection.textContent = `Live updates | Checked at ${new Date().toLocaleTimeString('en-GB')}`;
                if (payload.data.length !== cards.size) connection.textContent += ' | Reload to update the device list';
            } catch {
                connection.dataset.state = 'error';
                connection.textContent = 'Updates paused | Showing last available readings. Try Refresh.';
            } finally {
                clearTimeout(timeout);
                busy = false;
                refresh.disabled = false;
            }
        }
        refresh.addEventListener('click', update);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) update(); });
        update();
        setInterval(update, 5000);
    });
});
