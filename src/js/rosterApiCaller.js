
const searchInput = document.querySelector("input[data-input='search']")
const filterInput = document.querySelector("select[data-input='filter']");
const target = document.querySelector("tbody[data-table='tr-insert']");
const needs = document.querySelector("table[data-need]").dataset.need;

console.log(searchInput.value)
console.log(filterInput.value)
console.log(target)
console.log(needs)



searchInput.addEventListener("input", fetchData)
filterInput.addEventListener("input", fetchData)


async function fetchData(e){
    const response = await fetch(`/apex/api/publicData?search=${searchInput.value.trim()}&filter=${filterInput.value}&need=${needs}`);
    const data = await response.json();
    console.log(data);
    target.innerHTML = ""
    data.forEach(datum => {
        console.log(datum);
        target.innerHTML +=
          needs === "player"
            ? `
            <tr
                data-target="${datum.players_id}"
                data-player-name="${datum.players_name}?>"
                data-player-email="${datum.players_email}"
                data-player-position="${datum.players_position}"
                data-player-nationality="${datum.players_nationality}"
                data-player-market-value=" ${datum.players_marketValue}"
                data-contract-start="${datum.contracts_endDate}"
                data-contract-end="${datum.contracts_startDate}">
                <td>
                    <div class="roster-info">
                    <div class="roster-avatar"></div>
                    <div class="roster-details">
                    <div class="roster-name">${datum.players_name}</div>
                    <div class="roster-id">ID: #${datum.players_id}</div>
                    </div>
                    </div>
                </td>
                <td><span class="position-badge">${
                  datum.players_position
                }</span></td>
                <td>${datum.players_nationality}</td>
                <td>${datum.players_marketValue}</td>
                <td>${datum.contracts_endDate ?? "Endless"}</td>
                <td>
                <div class="action-buttons">
                    <a class="btn-action btn-view" onclick="openModal(${
                      datum.players_id
                    })"><img src="/src/public/detail.png" alt=""></a>
                    <a class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                    <a href="/dashboard/players/delete/${
                      datum.players_id
                    }" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                </div>
                </td>
            </tr>
        `
            : needs !== "team"
            ? `<tr
                data-target="${datum.coaches_id}"
                data-player-name="${datum.coaches_name}?>"
                data-player-email="${datum.coaches_email}"
                data-player-nationality="${datum.coaches_nationality}"
                data-contract-start="${datum.contracts_endDate}"
                data-contract-end="${datum.contracts_startDate}">
                <td>
                    <div class="roster-info">
                    <div class="roster-avatar"></div>
                    <div class="roster-details">
                    <div class="roster-name">${datum.coaches_name}</div>
                    <div class="roster-id">ID: #${datum.coaches_id}</div>
                    </div>
                    </div>
                </td>
                <td>${datum.coaches_nationality}</td>
                <td>${datum.contracts_startDate}</td>
                <td>${datum.contracts_endDate ?? "Endless"}</td>
                <td>
                <div class="action-buttons">
                    <a class="btn-action btn-view" onclick="openModal(${
                      datum.coaches_id
                    })"><img src="/src/public/detail.png" alt=""></a>
                    <a class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                    <a href="/dashboard/coaches/delete/${
                      datum.coaches_id
                    }" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                </div>
                </td>
            </tr>`
            : ` <tr
                    data-target="${datum.teams_id}"
                    data-team-name="${datum.teams_name}"
                    data-team-budget="${datum.teams_budget}"
                    data-team-manager="${datum.teams_manager}"
                >
                    <td>
                        <div class="roster-info">
                            <div class="roster-avatar"></div>
                            <div class="roster-details">
                                <div class="roster-name">${datum.teams_name}</div>
                                <div class="roster-id">ID: #${datum.teams_id}</div>
                            </div>
                        </div>
                    </td>
                    <td> ${datum.teams_budget} </td>
                    <td> ${datum.teams_manager}</td>
                    <td>
                    <div class="action-buttons">
                        <a class="btn-action btn-view" onclick="openModal(${datum.teams_id})"><img src="/src/public/detail.png" alt=""></a>
                        <a href="/dashboard/teams/edit/${datum.teams_id}" class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                        <a href="/dashboard/teams/delete/${datum.teams_id}" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                        </div>
                    </td>
                </tr>`;
    })
};