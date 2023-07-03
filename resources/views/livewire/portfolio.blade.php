<div>
    <div class="mb-est-48">
        <div class="flex items-center justify-center uppercase gap-est-8">
            <hr class="w-est-24 border-est-0.5 -mt-est-8 border-est-orange">
            <p class="font-normal text-est-16 text-est-orange">
                {{ __('layout.works') }}
            </p>
        </div>
        <h2 class="text-est-75 text-white font-work text-center font-bold">{{ __('layout.portfolio') }}</h2>
    </div>
    <div class="wrapper">
        <div class="carousel flex relative">
            @foreach ($jobs as $job)
                <img class="object-cover w-est-120 h-est-80" src="{{ Storage::url($job->images()->first()->url) }}" alt="{{ $job->name }} draggable="false">
            @endforeach
        </div>
        <div class="flex justify-center gap-est-8 items-center w-full mt-est-40 icons-scroll">
            <i id="left" class="fa-solid fa-circle-chevron-left text-est-28 text-est-orange hover:text-orange-300 cursor-pointer"></i>
            <i id="right" class="fa-solid fa-circle-chevron-right text-est-28 hover:text-orange-300 cursor-pointer"></i>
        </div>
    </div>
</div>

@push('modals')
    <script>
        const carousel = document.querySelector(".carousel");
        firstImg = carousel.querySelectorAll("img")[0];
        arrowIcons = document.querySelectorAll(".wrapper i");

        let isDragStart = false, prevPageX, isDragging = false, prevScrollLeft, positionDiff;

        const showHiddenIcons = () => {
            let scrollWidth = carousel.scrollWidth - carousel.clientWidth;
            arrowIcons[0].style.color = carousel.scrollLeft == 0 ? "#D9B779" : "#fba200";
            arrowIcons[1].style.color = carousel.scrollLeft == scrollWidth ? "#D9B779" : "#fba200";
        }

        arrowIcons.forEach(icon => {
            icon.addEventListener("click", () => {
                let firstImgWidth = firstImg.clientWidth + 2;
                carousel.scrollLeft += icon.id == "left" ? -firstImgWidth : firstImgWidth;
                setTimeout(() => showHiddenIcons(), 60);
            })
        })

        const autoSlide = () => {

            if(carousel.scrollLeft == (carousel.scrollWidth - carousel.clientWidth)) return;

            positionDiff = Math.abs(positionDiff);
            let firstImgWidth = firstImg.clientWidth + 2;
            let valDifference = firstImgWidth - positionDiff;

            if(carousel.scrollLeft > prevScrollLeft) {
                return carousel.scrollLeft += positionDiff > firstImgWidth / 3 ? valDifference : -positionDiff;
            }
            carousel.scrollLeft -= positionDiff > firstImgWidth / 3 ? valDifference : -positionDiff;
        }

        const dragStart = (e) => {
            isDragStart = true;
            prevPageX = e.pageX || e.touches[0].pageX;
            prevScrollLeft = carousel.scrollLeft;
        }

        const dragging = (e) => {
            if(!isDragStart) return;
            e.preventDefault();
            isDragging = true;
            carousel.classList.add('dragging');
            positionDiff = (e.pageX || e.touches[0].pageX) - prevPageX;
            carousel.scrollLeft = prevScrollLeft - positionDiff;
            showHiddenIcons();
        }

        const dragStop = () => {
            isDragStart = false;
            carousel.classList.remove('dragging');

            if(!isDragging) return;
            isDragging = false;
            autoSlide();
        }

        carousel.addEventListener("mousedown", dragStart);
        carousel.addEventListener("touchstart", dragStart);

        carousel.addEventListener("mousemove", dragging);
        carousel.addEventListener("touchmove", dragging);

        carousel.addEventListener("mouseup", dragStop);
        carousel.addEventListener("mouseleave", dragStop);
        carousel.addEventListener("touchend", dragStop);
    </script>
@endpush
