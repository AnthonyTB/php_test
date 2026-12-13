// Tab switching for the orders page
document.querySelectorAll('[data-tabs]').forEach((tablist) => {
    const tabs = [...tablist.querySelectorAll('[role="tab"]')];

    const select = (tab) => {
        for (const t of tabs) {
            const selected = t === tab;
            // Changes element attr to mark it as currently selected
            t.setAttribute('aria-selected', String(selected));
            document.getElementById(t.getAttribute('aria-controls')).hidden = !selected;
        }
    };

    tablist.addEventListener('click', (event) => {
        const tab = event.target.closest('[role="tab"]');
        if (tab) select(tab);
    });
});
