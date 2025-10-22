<input type="hidden" name="id" value="1"> 

            <div class="form-row">
                <label>Наименование</label>
                <input type="text" name="name" placeholder="Наименование" value="Мастер-класс по флористике" required>
            </div>
        
            <div class="form-row">
                <label>Фото</label>
                <div class="file-upload">
                    <label class="custom-file-upload">
                        <input type="file" name="photo" accept="image/*">
                        Выберите новый файл
                    </label>
                    <span class="file-name">Текущее фото: masterclass1.jpg</span>
                </div>
            </div>            
        
            <div class="form-row">
                <label>Стоимость/чел.</label>
                <input type="number" name="price" placeholder="Стоимость" value="150" required>
            </div>
        
            <div class="form-row">
                <label>Позиция</label>
                <input type="number" name="position" placeholder="Порядковый номер" value="2">
            </div>

            <div class="form-row">
                <label>Видимость</label>
                <input type="checkbox" name="visibility" value="1" checked>
            </div>
        
            <div class="form-row flexcent">
                <button type="submit" class="btn">Сохранить изменения</button>
            </div>