// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Interactive summary loader for mod_teste.
 *
 * @module     mod_teste/main
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';

/**
 * Fetch summary data using the configured Moodle transport (core/ajax or REST v2).
 *
 * @param {HTMLElement} button Refresh trigger button carrying data attributes.
 * @returns {Promise<{coursecount: number}>}
 */
const fetchSummary = async(button) => {
    const response = await fetch(button.dataset.url, {
        credentials: 'same-origin',
        headers: {'Accept': 'application/json'},
    });
    if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
    }
    const payload = await response.json();
    return payload.data || {};
};

/**
 * Initialise interactive refresh handling for a specific template instance.
 *
 * @param {string} rootId Unique DOM element ID produced by Mustache {{uniqid}}.
 */
export const init = (rootId) => {
    const root = document.getElementById(rootId);
    if (!root) {
        return;
    }
    const button = root.querySelector('[data-action="refresh"]');
    if (!button) {
        return;
    }

    button.addEventListener('click', async() => {
        button.disabled = true;
        try {
            const data = await fetchSummary(button);
            const countEl = root.querySelector('[data-field="coursecount"]');
            if (countEl && typeof data.coursecount !== 'undefined') {
                countEl.textContent = String(data.coursecount);
            }
            const statusEl = root.querySelector('[data-field="status"]');
            if (statusEl && typeof data.coursecount !== 'undefined') {
                statusEl.textContent = String(data.coursecount);
            }
        } catch (error) {
            Notification.exception(error);
        } finally {
            button.disabled = false;
        }
    });
};
