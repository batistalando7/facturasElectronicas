(function() {
        function centralizarMenuAtivo() {
            setTimeout(function() {
                // Pega o container do menu
                var navbarContent = document.querySelector('.navbar-content');
                if (!navbarContent) {
                    console.log('Container não encontrado');
                    return;
                }

                // Pega o link ativo (que tem a classe 'active' ou corresponde à URL)
                var activeLink = document.querySelector('.nxl-link.active');

                // Se não tiver classe active, procura pela URL
                if (!activeLink) {
                    var currentPath = window.location.pathname;
                    var allLinks = document.querySelectorAll('.nxl-link');

                    for (var i = 0; i < allLinks.length; i++) {
                        var href = allLinks[i].getAttribute('href');
                        if (!href || href === 'javascript:void(0);' || href === '#') continue;

                        var linkPath = href;
                        if (href.indexOf('http') === 0) {
                            try {
                                linkPath = new URL(href).pathname;
                            } catch (e) {}
                        }

                        if (linkPath === currentPath) {
                            activeLink = allLinks[i];
                            activeLink.classList.add('active');
                            break;
                        }
                    }
                }

                if (activeLink) {
                    // Expande os menus pais
                    var parentMenu = activeLink.closest('.nxl-hasmenu');
                    while (parentMenu) {
                        parentMenu.classList.add('open');
                        parentMenu = parentMenu.parentElement.closest('.nxl-hasmenu');
                    }

                    // Pega o item do menu (li)
                    var menuItem = activeLink.closest('.nxl-item');
                    if (!menuItem) {
                        menuItem = activeLink;
                    }

                    // MÉTODO 1: Tenta scrollIntoView simples
                    try {
                        menuItem.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center',
                            inline: 'nearest'
                        });
                        console.log('ScrollIntoView executado');
                    } catch (e) {
                        console.log('ScrollIntoView falhou, tentando método alternativo');
                    }

                    // MÉTODO 2: Força o scroll no navbar-content (fallback)
                    setTimeout(function() {
                        var navbarContent = document.querySelector('.navbar-content');
                        if (navbarContent) {
                            // Calcula a posição relativa do item dentro do container
                            var containerRect = navbarContent.getBoundingClientRect();
                            var itemRect = menuItem.getBoundingClientRect();

                            // Posição relativa do item em relação ao container
                            var relativeTop = itemRect.top - containerRect.top;
                            var targetScroll = navbarContent.scrollTop + relativeTop - (
                                containerRect.height / 2) + (itemRect.height / 2);

                            if (targetScroll > 0) {
                                navbarContent.scrollTop = targetScroll;
                                console.log('Scroll manual aplicado:', targetScroll);
                            }
                        }
                    }, 100);
                } else {
                    console.log('Nenhum link ativo encontrado');
                }
            }, 300);
        }

        // Executa em vários momentos
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(centralizarMenuAtivo, 100);
            setTimeout(centralizarMenuAtivo, 300);
            setTimeout(centralizarMenuAtivo, 500);
        });

        window.addEventListener('load', function() {
            setTimeout(centralizarMenuAtivo, 200);
            setTimeout(centralizarMenuAtivo, 400);
        });

        if (typeof Livewire !== 'undefined') {
            document.addEventListener('livewire:navigated', function() {
                setTimeout(centralizarMenuAtivo, 200);
                setTimeout(centralizarMenuAtivo, 400);
            });
        }
    })();