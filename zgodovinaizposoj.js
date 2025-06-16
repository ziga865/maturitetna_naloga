 document.addEventListener('DOMContentLoaded', function() {
    const circles = [
                { size: 120, left: '5%', top: '10%' },
                { size: 250, left: '20%', top: '60%' },
                { size: 150, left: '96%', top: '20%' },
                { size: 200, left: '93%', top: '80%' },
                { size: 60, left: '40%', top: '30%' },
                { size: 130, left: '5%', top: '90%' },
                { size: 70, left: '1%', top: '35%' },
                { size: 70, left: '85%', top: '25%' },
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
                document.body.appendChild(element);
            });

        
            function checkScroll() {
                const container = document.querySelector('.main-container');
                if (container.scrollHeight <= container.clientHeight) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = 'auto';
                }
            }

    
            checkScroll();
            window.addEventListener('resize', checkScroll);
        });

      