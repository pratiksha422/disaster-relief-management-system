// Replace this function in main.js
function loadReports(tableId, adminMode = false) {
  const tb = document.getElementById(tableId);
  if (!tb) return;

  // Auto-detect if we're in /admin subfolder
  const base = window.location.pathname.includes('/admin/') ? '../php/' : 'php/';

  fetch(base + 'get-reports.php')
    .then(r => r.json())
    .then(data => {
      tb.innerHTML = '';
      if (!data.length) {
        tb.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#888">No reports yet.</td></tr>';
        return;
      }
      data.forEach(r => {
        const badge = r.status === 'Resolved'
          ? `<span class="badge badge-resolved">Resolved</span>`
          : `<span class="badge badge-pending">Pending</span>`;
        const action = adminMode
          ? `<button class="btn btn-sm btn-green" onclick="updateStatus(${r.id},'${r.status}')">
              ${r.status === 'Pending' ? 'Mark Resolved' : 'Mark Pending'}
             </button>`
          : '';
        tb.innerHTML += `<tr>
          <td>${r.name}</td>
          <td>${r.location}</td>
          <td>${r.disaster_type}</td>
          <td style="max-width:200px">${r.description.substring(0,60)}...</td>
          <td>${badge}</td>
          ${adminMode ? `<td>${action}</td>` : ''}
        </tr>`;
      });
    })
    .catch(() => {
      tb.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#888">Failed to load reports.</td></tr>';
    });
}

// Also fix updateStatus and loadResources the same way
function updateStatus(id, current) {
  const newStatus = current === 'Pending' ? 'Resolved' : 'Pending';
  const base = window.location.pathname.includes('/admin/') ? '../php/' : 'php/';
  fetch(base + 'update-status.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({ id, status: newStatus })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) loadReports('reports-table', true);
    else showAlert(res.message, 'error');
  });
}

function loadResources(containerId) {
  const el = document.getElementById(containerId);
  if (!el) return;
  const base = window.location.pathname.includes('/admin/') ? '../php/' : 'php/';
  fetch(base + 'get-resources.php')
    .then(r => r.json())
    .then(data => {
      el.innerHTML = '';
      if (!data.length) { el.innerHTML = '<p style="color:#888">No resources available.</p>'; return; }
      data.forEach(r => {
        el.innerHTML += `<div class="resource-card">
          <h3>🎁 ${r.resource_name}</h3>
          <div class="qty">${r.quantity}</div>
          <p>📍 ${r.location}</p>
          <p>📞 ${r.contact}</p>
        </div>`;
      });
    });
}