<?php include $this->resolve("partials/_header-zalogowany.php"); ?>

<section id="settings-page">

    <div class="container col-xxl-8 px-4 py-5 whole-page">
        <div class="mask align-items-center h-100 gradient-custom-3 py-3 px-3 login-content">
            <h4 class="mb-3">Ustawienia</h4>

            <div class="row tables">
                <div class="col-md-4">
                    <h3>Edycja kategorii</h3>
                    <div class="d-grid gap-2">
                        <button type="button"
                            href=""
                            class="btn btn-primary py-2 btn-main text-start edit-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#editCategoryModal"
                            data-type="income"
                            data-title="Edycja kategorii przychodów">
                            Przychody
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-main text-start edit-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#editCategoryModal"
                            data-type="expense"
                            data-title="Edycja kategorii wydatków">
                            Wydatki
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-main text-start edit-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#editCategoryModal"
                            data-type="payment"
                            data-title="Edycja sposobów płatności">
                            Sposoby płatności
                        </button>
                    </div>
                </div>

                <div class="col-md-4">
                    <h3>Dodanie kategorii</h3>
                    <div class="d-grid gap-2">
                        <button type="button"
                            class="btn btn-primary py-2 btn-second text-start add-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal"
                            data-type="income"
                            data-title="Dodanie kategorii przychodów">
                            Przychody
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-second text-start add-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal"
                            data-type="expense"
                            data-title="Dodanie kategorii wydatków">
                            Wydatki
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-second text-start add-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal"
                            data-type="payment"
                            data-title="Dodanie sposobu płatności">
                            Sposoby płatności
                        </button>
                    </div>
                </div>

                <div class="col-md-4">
                    <h3>Usunięcie kategorii</h3>
                    <div class="d-grid gap-2">
                        <button type="button"
                            class="btn btn-primary py-2 btn-main text-start delete-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteCategoryModal"
                            data-type="income"
                            data-title="Usuwanie kategorii przychodów">
                            Przychody
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-main text-start delete-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteCategoryModal"
                            data-type="expense"
                            data-title="Usuwanie kategorii wydatków">
                            Wydatki
                        </button>

                        <button type="button"
                            class="btn btn-primary py-2 btn-main text-start delete-category-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteCategoryModal"
                            data-type="payment"
                            data-title="Usuwanie sposobu płatności">
                            Sposoby płatności
                        </button>
                    </div>
                </div>

                <div class="col-12">
                    <h3 class="mt-4">Edycja konta użytkownika</h3>
                    <button type="button"
                        class="btn btn-primary w-100 py-2 my-2 btn-main"
                        data-bs-toggle="modal"
                        data-bs-target="#editUserModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-wrench-adjustable" viewBox="0 0 16 16">
                            <path d="M16 4.5a4.5 4.5 0 0 1-1.703 3.526L13 5l2.959-1.11q.04.3.041.61" />
                            <path d="M11.5 9c.653 0 1.273-.139 1.833-.39L12 5.5 11 3l3.826-1.53A4.5 4.5 0 0 0 7.29 6.092l-6.116 5.096a2.583 2.583 0 1 0 3.638 3.638L9.908 8.71A4.5 4.5 0 0 0 11.5 9m-1.292-4.361-.596.893.809-.27a.25.25 0 0 1 .287.377l-.596.893.809-.27.158.475-1.5.5a.25.25 0 0 1-.287-.376l.596-.893-.809.27a.25.25 0 0 1-.287-.377l.596-.893-.809.27-.158-.475 1.5-.5a.25.25 0 0 1 .287.376M3 14a1 1 0 1 1 0-2 1 1 0 0 1 0 2" />
                        </svg>
                        Edycja danych
                    </button>

                    <button type="button"
                        class="btn btn-primary w-100 py-2 mb-3"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteAccountModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-x" viewBox="3 3 11 11">
                            <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                        </svg>
                        Usuń konto
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="/settings/add-category" method="POST">
                    <?php include $this->resolve('partials/_csrf.php') ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="addCategoryModalLabel">Dodanie kategorii</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Ukryte pole określające tabelę (income / expense / payment) -->
                        <input type="hidden" name="category_type" id="addModalCategoryType">

                        <!-- Pole na nazwę nowej kategorii -->
                        <div class="mb-3">
                            <label for="addCategoryName" class="form-label">Nazwa nowej pozycji:</label>
                            <input type="text" class="form-control" name="category_name" id="addCategoryName" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-primary btn-main">Zatwierdź</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/settings/delete-account" method="POST">
                    <input type="hidden" name="_METHOD" value="DELETE">
                    <?php include $this->resolve('partials/_csrf.php'); ?>
                    <div class="modal-header">
                        <h5 class="modal-title text-danger">Usunięcie konta</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>
                    <div class="modal-body">
                        <p>Czy na pewno chcesz trwale usunąć swoje konto? Tej operacji nie można cofnąć.</p>
                        <div class="mb-3">
                            <label for="deleteAccountPassword" class="form-label">Potwierdź hasłem:</label>
                            <input type="password" class="form-control" id="deleteAccountPassword" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-danger">Usuń konto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="/settings/delete-category" method="POST">
                    <?php include $this->resolve('partials/_csrf.php') ?>
                    <input type="hidden" name="_METHOD" value="DELETE" />
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteCategoryModalLabel">Usuwanie kategorii</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Ukryte pole określające tabelę (income / expense / payment) -->
                        <input type="hidden" name="category_type" id="deleteModalCategoryType">

                        <!-- Lista kategorii do usunięcia -->
                        <div class="mb-3">
                            <label for="deleteCategorySelect" class="form-label">Wybierz pozycję do usunięcia:</label>
                            <select class="form-select" name="category_id" id="deleteCategorySelect" required>
                                <!-- Opcje zostaną uzupełnione dynamicznie przez JS -->
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-danger">Usuń</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="/settings/edit-category" method="POST">
                    <?php include $this->resolve('partials/_csrf.php') ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCategoryModalLabel">Edycja kategorii</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Ukryte pole określające, którą tabelę edytujemy (income / expense / payment) -->
                        <input type="hidden" name="category_type" id="modalCategoryType">

                        <!-- Lista dotychczasowych nazw -->
                        <div class="mb-3">
                            <label for="existingCategorySelect" class="form-label">Wybierz pozycję do edycji:</label>
                            <select class="form-select" name="category_id" id="existingCategorySelect" required>
                                <!-- Opcje zostaną uzupełnione dynamicznie przez JS -->
                            </select>
                        </div>

                        <!-- Pole na nową nazwę -->
                        <div class="mb-3">
                            <label for="newCategoryName" class="form-label">Nowa nazwa:</label>
                            <input type="text" class="form-control" name="new_name" id="newCategoryName" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-primary btn-main">Zapisz zmiany</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="/settings/edit-category" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCategoryModalLabel">Edycja kategorii</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>

                    <div class="modal-body">
                        <!-- Ukryte pole określające, którą tabelę edytujemy (income / expense / payment) -->
                        <input type="hidden" name="category_type" id="modalCategoryType">

                        <!-- Lista dotychczasowych nazw -->
                        <div class="mb-3">
                            <label for="existingCategorySelect" class="form-label">Wybierz pozycję do edycji:</label>
                            <select class="form-select" name="category_id" id="existingCategorySelect" required>
                                <!-- Opcje zostaną uzupełnione dynamicznie przez JS -->
                            </select>
                        </div>

                        <!-- Pole na nową nazwę -->
                        <div class="mb-3">
                            <label for="newCategoryName" class="form-label">Nowa nazwa:</label>
                            <input type="text" class="form-control" name="new_name" id="newCategoryName" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-primary btn-main">Zapisz zmiany</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edycja danych użytkownika -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="/settings/update-user" method="POST">
                    <?php include $this->resolve('partials/_csrf.php') ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel">Edycja danych użytkownika</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editUserName" class="form-label">Imię:</label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                id="editUserName"
                                value="<?= e($user['name'] ?? '') ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="editUserEmail" class="form-label">Adres e-mail:</label>
                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                id="editUserEmail"
                                value="<?= e($user['email'] ?? '') ?>"
                                required>
                        </div>

                        <hr>
                        <p class="text-muted small mb-2">Wypełnij poniższe pola tylko, jeśli chcesz zmienić hasło:</p>

                        <div class="mb-3">
                            <label for="editUserPassword" class="form-label">Nowe hasło:</label>
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                id="editUserPassword"
                                autocomplete="new-password">
                        </div>

                        <div class="mb-3">
                            <label for="editUserConfirmPassword" class="form-label">Powtórz nowe hasło:</label>
                            <input
                                type="password"
                                class="form-control"
                                name="confirm_password"
                                id="editUserConfirmPassword"
                                autocomplete="new-password">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                        <button type="submit" class="btn btn-primary btn-main">Zapisz zmiany</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    // Przekazanie list pobranych w kontrolerze PHP do obiektu JS
    const categoriesData = {
        income: <?= json_encode($incomeCategories ?? []) ?>,
        expense: <?= json_encode($expenseCategories ?? []) ?>,
        payment: <?= json_encode($paymentMethods ?? []) ?>
    };

    const editModal = document.getElementById('editCategoryModal');
    const modalTitle = document.getElementById('editCategoryModalLabel');
    const categoryTypeInput = document.getElementById('modalCategoryType');
    const categorySelect = document.getElementById('existingCategorySelect');
    const newNameInput = document.getElementById('newCategoryName');

    // Reakcja na otwarcie okna modalnego
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget; // Kliknięty przycisk
        const type = button.getAttribute('data-type');
        const title = button.getAttribute('data-title');

        // Ustawienie tytułu okna i ukrytego typu
        modalTitle.textContent = title;
        categoryTypeInput.value = type;

        // Wyczyszczenie i wypełnienie listy <select>
        categorySelect.innerHTML = '<option value="" selected disabled>-- Wybierz z listy --</option>';
        newNameInput.value = '';

        const items = categoriesData[type] || [];
        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            categorySelect.appendChild(option);
        });
    });

    //Dodawanie kategorii
    const addModal = document.getElementById('addCategoryModal');
    const addModalTitle = document.getElementById('addCategoryModalLabel');
    const addCategoryTypeInput = document.getElementById('addModalCategoryType');
    const addCategoryNameInput = document.getElementById('addCategoryName');

    addModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const type = button.getAttribute('data-type');
        const title = button.getAttribute('data-title');

        addModalTitle.textContent = title;
        addCategoryTypeInput.value = type;
        addCategoryNameInput.value = '';
    });

    //Usuwanie kategorii
    const deleteModal = document.getElementById('deleteCategoryModal');
    const deleteModalTitle = document.getElementById('deleteCategoryModalLabel');
    const deleteCategoryTypeInput = document.getElementById('deleteModalCategoryType');
    const deleteCategorySelect = document.getElementById('deleteCategorySelect');

    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const type = button.getAttribute('data-type');
        const title = button.getAttribute('data-title');

        deleteModalTitle.textContent = title;
        deleteCategoryTypeInput.value = type;

        deleteCategorySelect.innerHTML = '<option value="" selected disabled>-- Wybierz z listy --</option>';

        const items = categoriesData[type] || [];
        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            deleteCategorySelect.appendChild(option);
        });
    });
</script>

<?php include $this->resolve("partials/_footer.php"); ?>