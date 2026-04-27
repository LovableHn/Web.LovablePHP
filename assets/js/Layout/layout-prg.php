<script>

    document.addEventListener("DOMContentLoaded", () => {
        var usuario = '<?php echo $_SESSION['CODUSU']; ?>';
        var isDev = '<?php echo $_SESSION['DEV']; ?>';
        var anoing = '<?php echo isset($_SESSION['ANOING']) ? $_SESSION['ANOING'] : ''; ?>';
        var numemp = '<?php echo isset($_SESSION['NUMEMP']) ? $_SESSION['NUMEMP'] : ''; ?>';

        // ── Routing: /$_SESSION['PROJECT_DIR'] . "/ZLOxxxxP  →  /$_SESSION['PROJECT_DIR'] . "/PRG/xxx/ZLOxxxxP.php ──
        (function handleShortRoute() {
            const path = window.location.pathname;
            const shortRoute = /^\/(?:dev\/)?LovablePHP\/(ZLO[\w-]+?)(?:\.php)?$/i.exec(path);
            if (!shortRoute) return;

            const progName = shortRoute[1].toUpperCase();


            // Páginas derivadas (ej. ZLO0013P-DETALLE)
            const derivedRoute = /^(ZLO[\w]+?)-([\w]+)$/i.exec(progName);
            if (derivedRoute) {
                const parentProg = derivedRoute[1].toUpperCase();
                fetch(`/API.LovablePHP/Opc/LayoutP/?code=${usuario}`)
                    .then((r) => r.json())
                    .then((data) => {
                        if (data.code === 200) {
                            const parent = data.data.find((p) => p.CATNOM.toUpperCase() === parentProg);
                            const modulo = parent ? parent.DETC91 : "ZAI";
                            window.location.replace(`/${isDev}LovablePHP-Desarrollo/PRG/${modulo}/${progName}.php`);
                        }
                    })
                    .catch(() => {
                        window.location.replace(`/${isDev}LovablePHP-Desarrollo/PRG/ZAI/${progName}.php`);
                    });
                return;
            }

            // Ruta normal: busca módulo en API y redirige
            fetch(`/API.LovablePHP/Opc/LayoutP/?code=${usuario}`)
                .then((r) => r.json())
                .then((data) => {
                    if (data.code === 200) {
                        const prog = data.data.find((p) => p.CATNOM.toUpperCase() === progName);
                        if (prog) {
                            window.location.replace(`/${isDev}LovablePHP-Desarrollo/PRG/${prog.DETC91}/${prog.CATNOM}.php`);
                        } else {
                            console.warn(`[Router] Programa "${progName}" no encontrado en el menú del usuario.`);
                        }
                    }
                })
                .catch((err) => console.error("[Router] Error al resolver ruta corta:", err));
        })();
        // ──────────────────────────────────────────────────────────────────────

        // Ocultar spinner tras 1 s
        const spinner = document.querySelector(".spinner-wrapper");
        setTimeout(() => (spinner.style.display = "none"), 1000);

        // Tooltips de Bootstrap
        document
            .querySelectorAll('[data-bs-toggle="tooltip"]')
            .forEach((el) => new bootstrap.Tooltip(el));

        // Dropdown de administrador
        if (usuario === "MARVIN") {
            const adminMenu = document.getElementById("dropdown-admin");
            adminMenu.insertAdjacentHTML(
                "beforeend",
                `
      <div class="dropdown-menu dropdown-menu-end pt-0"
           style="position: absolute; inset: 0px 0px auto auto;
                  margin: 0; transform: translate(0,42px);"
           data-popper-placement="bottom-end">
        <div class="dropdown-header bg-light py-2">
          <div class="fw-semibold">Opciones de administrador</div>
        </div>
        <a class="dropdown-item p-2"
           href="/${isDev}LovablePHP-Desarrollo/PRG/Admin/Usuarios.php">
          <i class="fa-solid fa-user me-2"></i>Usuarios
        </a>
        <a class="dropdown-item p-2"
           href="/${isDev}LovablePHP-Desarrollo/PRG/Admin/Opciones.php">
          <i class="fa-solid fa-bars me-2"></i>Menú
        </a>
      </div>
    `
            );
        }

        // Área por defecto
        if (anoing == 0 && numemp == 0) {
            anoing = 1;
            numemp = 1;
        } else {
            fetch(
                `/API.LovablePHP/ZLO0016P/FindArea/?anoing=${anoing}&numemp=${numemp}`
            )
                .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
                .then((data) => {
                    if (data.code === 200) {
                        const { SECDEP, SECCOD, SECDES } = data.data;
                        // document.getElementById("descripArea").textContent = SECDES;
                        areaDesc = SECDES;
                        areaId = SECDEP;
                        seccionId = SECCOD;
                        document.getElementById("isEmpleado").insertAdjacentHTML(
                            "beforeend",
                            `
              <div class="col-12">
                <span class="text-end" style="font-size:14px;">
                  Depto: (${SECDEP}) ${SECDES}
                </span>
              </div>
            `
                        );
                    }
                })
                .catch(console.error);
        }
        // Compañía
        fetch(`/API.LovablePHP/Access/GetCia/?anoing=${anoing}&numemp=${numemp}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code === 200)
                    document.getElementById("userCia").textContent = data.data[0].COMDES;
            })
            .catch(console.error);

        const currentUrl = window.location.href;
        const urlParts = currentUrl.split("/");

        // ── Parsing robusto de URL ──────────────────────────────────────────
        // Funciona con o sin prefijo de dev y con cualquier hostname/puerto.
        // Busca el segmento "PRG" en la ruta y toma los dos siguientes.
        const pathname = window.location.pathname;
        const pathSegments = pathname.split("/").filter(Boolean);
        const prgIdx = pathSegments.findIndex(s => s.toUpperCase() === "PRG");
        const module = prgIdx >= 0 ? pathSegments[prgIdx + 1] ?? "" : "";
        const program = prgIdx >= 0
            ? (pathSegments[prgIdx + 2] ?? "").replace(/\.php$/i, "").substring(0, 8).toUpperCase()
            : "";
        // ────────────────────────────────────────────────────────────────────

        // Módulos
        fetch(`/API.LovablePHP/Opc/LayoutM/?code=${usuario}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code === 200) {
                    const menu = document.getElementById("menu-display");

                    data.data.forEach(({ APLDES, DETC91 }) => {
                        //aria-expanded="true"
                        menu.insertAdjacentHTML(
                            "beforeend",
                            `
            <li class="nav-group me-2 ms-2 mt-1 ${module.toUpperCase() === DETC91.toUpperCase() ? "show" : ""}" >
              <a class="nav-link nav-group-toggle"
                 style="font-size:13px; white-space:normal;" href="#">
                <i class="fa-solid fa-folder me-2 ms-2"></i>${APLDES}
              </a>
              <ul class="nav-group-items">
                <div id="${DETC91}"></div>
              </ul>
            </li>
          `
                        );
                    });
                }
            })
            .finally(() => {
                // Submódulos
                fetch(`/API.LovablePHP/Opc/LayoutSCount/?code=${usuario}`)
                    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
                    .then((countData) => {
                        if (countData.code !== 200) return;
                        fetch(`/API.LovablePHP/Opc/LayoutS/`)
                            .then((res) =>
                                res.ok ? res.json() : Promise.reject(res.statusText)
                            )
                            .then((data) => {
                                if (data.code === 200) {
                                    countData.data.forEach((sm) => {
                                        let isActive = false;
                                        sm.PROGRAMAS.forEach((p) => {
                                            // Comparación case-insensitive
                                            if (program === p.toUpperCase()) {
                                                isActive = true;
                                            }
                                        });
                                        data.data.forEach((s) => {
                                            if (sm.CATSEC === s.CATSE1) {
                                                document.getElementById(sm.DETC91).insertAdjacentHTML(
                                                    "beforeend",
                                                    `
                          <li class="nav-group ${isActive ? "show" : ""}" aria-expanded="false">
                            <a class="nav-link nav-group-toggle"
                               style="font-size:13px; white-space:normal;" href="#">
                              <i class="fa-solid fa-folder me-2 ms-2"></i>
                              ${s.CATDES.toUpperCase()}
                            </a>
                            <ul class="nav-group-items">
                              <div id="${sm.DETC91}-${s.CATSE1}">
                                <li class="nav-item" id="hiddenli">
                                  <a class="nav-link" href="#"></a>
                                </li>
                              </div>
                            </ul>
                          </li>
                        `
                                                );
                                            }
                                        });
                                    });
                                }
                            });
                    })
                    .finally(() => {
                        // Programas
                        setTimeout(() => {
                            fetch(`/API.LovablePHP/Opc/LayoutP/?code=${usuario}`)
                                .then((res) =>
                                    res.ok ? res.json() : Promise.reject(res.statusText)
                                )
                                .then((data) => {
                                    if (data.code === 200) {
                                        const programas = data.data.sort((a, b) =>
                                            a.CATNOM.localeCompare(b.CATNOM)
                                        );
                                        const descProg = (txt) =>
                                            txt
                                                .trim()
                                                .replace(/\s+/g, " ")
                                                .split(" ")
                                                .map((w, i) => ((i + 1) % 3 === 0 ? w + "<br>" : w + " "))
                                                .join("");

                                        programas.forEach((p) => {
                                            const container = document.getElementById(
                                                `${p.DETC91}-${p.CATSEC}`
                                            );
                                            try {
                                                // Comparación case-insensitive
                                                const isCurrentProg = program !== "" &&
                                                    program === p.CATNOM.toUpperCase().substring(0, 8);

                                                container.insertAdjacentHTML(
                                                    "beforeend",
                                                    `
                                                    <li class="nav-item">
                                                    <a class="nav-link ${isCurrentProg ? "active" : ""} " style="font-size:13px; white-space:normal;"
                                                        href="/${isDev}LovablePHP-Desarrollo/PRG/${p.DETC91}/${p.CATNOM}.php">
                                                        <span class="nav-icon"></span>
                                                        <i class="fa-solid fa-circle me-2 ms-2" style="font-size:8px;"></i>
                                                        ${descProg(p.CATDE1).toUpperCase()}
                                                    </a>
                                                    </li>`
                                                );

                                                const hidden = container.querySelector("#hiddenli");
                                                if (hidden) hidden.remove();
                                            } catch (error) {
                                                console.error(
                                                    `Error al insertar el programa ${p.DETC91}-${p.CATSEC}: ${error}`
                                                );
                                            }
                                        });
                                    }
                                })
                                .then(() => {
                                    document.querySelectorAll(".nav-group").forEach((nav) => {
                                        setTimeout(() => {
                                            if (nav.classList.contains("show")) {
                                                const ico = nav.querySelector(
                                                    ".fa-folder, .fa-folder-open"
                                                );
                                                if (ico) ico.classList.replace("fa-folder", "fa-folder-open");
                                            }
                                        }, 200);
                                        nav.addEventListener("click", function () {
                                            setTimeout(() => {
                                                document.querySelectorAll(".nav-group").forEach((n) => {
                                                    const i = n.querySelector(".fa-folder-open");
                                                    if (i)
                                                        i.classList.replace("fa-folder-open", "fa-folder");
                                                });
                                            }, 10);
                                            setTimeout(() => {
                                                if (this.classList.contains("show")) {
                                                    const i = this.querySelector(
                                                        ".fa-folder, .fa-folder-open"
                                                    );
                                                    if (i) i.classList.replace("fa-folder", "fa-folder-open");
                                                    
                                                    setTimeout(() => {
                                                        this.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                                    }, 50); // Small delay to let the animation start
                                                }
                                            }, 300);
                                        });
                                    });

                                    // ── Scroll automático al item activo ──
                                    setTimeout(() => {
                                        const activeLink = document.querySelector(
                                            ".sidebar-nav .nav-link.active"
                                        );
                                        if (activeLink) {
                                            activeLink.scrollIntoView({
                                                block: "center",
                                                behavior: "smooth"
                                            });
                                        }
                                    }, 400);
                                });
                        }, 1000);
                    });
            })
            .catch(console.error);

        //BOTONES
        let tab;
        document.querySelectorAll(".tablist__tab").forEach((tabEl) => {
            tabEl.addEventListener("click", () => {
                document.querySelectorAll(".tablist__tab").forEach((t) => {
                    t.classList.remove("is-active");
                    t.setAttribute("aria-selected", "false");
                });
                tabEl.classList.add("is-active");
                tabEl.setAttribute("aria-selected", "true");
                const activeTabId = tabEl.id;
                tab = activeTabId.substring(3, 4);
                document.cookie = `tabselected3=${tab}`;
                document.querySelectorAll(".tablist__panel").forEach((panel) => {
                    panel.setAttribute("aria-hidden", "true");
                    panel.classList.add("is-hidden");
                });
                const activePanel = document.getElementById(`panel${tab}`);
                if (activePanel) {
                    activePanel.setAttribute("aria-hidden", "false");
                    activePanel.classList.remove("is-hidden");
                }
            });
        });
    });

    function fetchData(url) {
        return fetch(url)
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`Error en la solicitud a ${url}`);
                }
                return response.json();
            })
            .catch((error) => {
                console.error("Error al obtener los datos:", error);
            });
    }

    function deleteCookies() {
        var cookies = document.cookie.split(";");

        for (var i = 0; i < cookies.length; i++) {
            var cookie = cookies[i];
            var eqPos = cookie.indexOf("=");
            var name = eqPos > -1 ? cookie.substr(0, eqPos) : cookie;
            document.cookie = name + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/";
        }
        localStorage.clear();
        window.location.href = "/login.php";
    }
    function setCookie(nombre, valor, expiracion) {
        var fechaExpiracion = new Date();
        fechaExpiracion.setTime(
            fechaExpiracion.getTime() + expiracion * 24 * 60 * 60 * 1000
        );
        var cookie =
            nombre +
            "=" +
            encodeURIComponent(valor) +
            ";expires=" +
            fechaExpiracion.toUTCString() +
            ";path=/";
        document.cookie = cookie;
    }
    function getCookie(nombre) {
        var cookieName = nombre + "=";
        var cookies = document.cookie.split(";");
        for (var i = 0; i < cookies.length; i++) {
            var cookie = cookies[i].trim();
            if (cookie.indexOf(cookieName) === 0) {
                return decodeURIComponent(cookie.substring(cookieName.length));
            }
        }
        return null;
    }
    function logOut() {
        window.location.assign('/<?php echo $_SESSION['DEV'] ><?php echo $_SESSION['PROJECT_DIR']; ?>/index.php?logout=1');
    }
    function combineNumbers(num1, num2) {
        let combined = num1 + num2;
        while (combined.length < 6) {
            num1 += "0";
            combined = num1 + num2;
        }
        return parseInt(combined);
    }

</script>