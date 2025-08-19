<form class="add-lead-form">
    <table>
        <tbody>
            <tr>
                <td>
                    <label>ИНН</label></td>
                <td>
                    <input type="text" name="inn" value="" />
                    <button class="search-company-btn"></button>
                </td>
            </tr>
            <tr>
                <td>
                    <label>Организация</label>
                </td>
                <td>
                    <input type="text" name="company_name" readonly/>
                </td>
            </tr>
            <tr>
                <td>
                    <label>Город</label>
                </td>
                <td>
                    <input type="text" name="city" value="" class="short" />
                </td>
            </tr>
            <tr>
                <td>
                    <label>Телефон</label>
                </td>
                <td>
                    <input type="text" name="phone1" value="" placeholder="+7 (999) 999-99-99" class="short" />
                    <div class="open-field" data-type="open" data-field="phone2" data-open-field="phone1">+</div>
                </td>
            </tr>
            <tr data-action-form-field="phone2" style="display: none;">
                <td>
                    <label>Телефон 2</label>
                </td>
                <td>
                    <input type="text" name="phone2" value="" placeholder="+7 (999) 999-99-99" class="short" />
                    <div class="open-field" data-type="open" data-field="phone3" data-open-field="phone2">+</div>
                </td>
            </tr>
            <tr data-action-form-field="phone3" style="display: none;">
                <td>
                    <label>Телефон 3</label>
                </td>
                <td>
                    <input type="text" name="phone3" value="" placeholder="+7 (999) 999-99-99" class="short" />
                </td>
            </tr>
            <tr>
                <td>
                    <label>Эл. почта</label>
                </td>
                <td>
                    <input type="text" name="email1" value="" class="short" />
                    <div class="open-field" data-type="open" data-field="email2" data-open-field="email1">+</div>
                </td>
            </tr>
            <tr data-action-form-field="email2" style="display: none;">
                <td>
                    <label>Эл. почта 2</label>
                </td>
                <td>
                    <input type="text" name="email2" value="" class="short" />
                    <div class="open-field" data-type="open" data-field="email3" data-open-field="email2">+</div>
                </td>
            </tr>
            <tr data-action-form-field="email3" style="display: none;">
                <td>
                    <label>Эл. почта 3 </label>
                </td>
                <td>
                    <input type="text" name="email3" value="" class="short" />
                </td>
            </tr>
            <tr>
                <td>
                    <label>Имя</label>
                </td>
                <td>
                    <input type="text" name="name" value="" />
                </td>
            </tr>
            <tr>
                <td>
                    <label>Комментарий</label>
                </td>
                <td>
                    <textarea name="comment"></textarea>
                </td>
            </tr>
        </tbody>
    </table>
    <input type="hidden" name="user_id" value="<?= $USER->id; ?>" />
    <input type="hidden" name="action" value="add-lead" />
    <input type="hidden" name="_form" value="add-lead" />
    <button class="add-lead-data">Сохранить</button>
</form>