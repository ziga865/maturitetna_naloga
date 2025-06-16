function toggleAddForm() {
            var form = document.getElementById('addDeviceForm');
            form.style.display = form.style.display === 'none' ? 'flex' : 'none';
        }

        function toggleEditForm(deviceId, deviceName, deviceType, quantity, purchasePrice) {
            var form = document.getElementById('editDeviceForm');
            
            document.getElementById('edit_device_id').value = deviceId;
            document.getElementById('edit_device_name').value = deviceName;
            document.getElementById('edit_device_type').value = deviceType;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_purchase_price').value = purchasePrice;
            
            form.style.display = 'flex';
        }

        function toggleBorrowForm(deviceId, deviceName, availableQuantity) {
            var form = document.getElementById('borrowDeviceForm');
            
            document.getElementById('borrow_device_id').value = deviceId;
            document.getElementById('borrow_device_name').value = deviceName;
            document.getElementById('borrow_quantity').max = availableQuantity;
            document.getElementById('available_quantity').textContent = availableQuantity;
            
            form.style.display = 'flex';
        }

        function closeAllModals() {
            document.getElementById('addDeviceForm').style.display = 'none';
            document.getElementById('editDeviceForm').style.display = 'none';
            document.getElementById('borrowDeviceForm').style.display = 'none';
        }

        function confirmDelete(deviceId) {
            if (confirm('Ali ste prepričani, da želite izbrisati to napravo? To bo izbrisalo tudi vso zgodovino izposoj te naprave.')) {
                window.location.href = 'zaloga.php?delete=' + deviceId;
            }
        }

        window.onload = function() {
            const content = document.querySelector('.content');
            const circles = [
                { size: 120, left: '5%', top: '10%' },
                { size: 250, left: '20%', top: '60%' },
                { size: 150, left: '96%', top: '20%' },
                { size: 200, left: '93%', top: '80%' },
                { size: 60, left: '40%', top: '30%' },
                { size: 130, left: '5%', top: '90%' },
                { size: 70, left: '1%', top: '35%' },
                { size: 70, left: '50%', top: '75%' },
                { size: 130, left: '65%', top: '50%' },
                { size: 85, left: '40%', top: '55%' },
                { size: 95, left: '70%', top: '85%' },
                { size: 65, left: '90%', top: '50%' }
            ];
            
            circles.forEach(circle => {
                const element = document.createElement('div');
                element.className = 'circle';
                element.style.width = `${circle.size}px`;
                element.style.height = `${circle.size}px`;
                element.style.left = circle.left;
                element.style.top = circle.top;
                element.style.animationDuration = `${3 + Math.random() * 2}s`;
                content.appendChild(element);
            });
        };