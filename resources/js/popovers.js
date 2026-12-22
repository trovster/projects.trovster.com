// A tap outside a popover closes it before its click fires, so the click would land on whatever is underneath.
let pressedWithPopover = null

document.addEventListener('pointerdown', () => {
  pressedWithPopover = document.querySelector(':popover-open')
}, true)

document.addEventListener('click', event => {
  // Clicks from the keyboard or a script have no detail, and no press before them.
  if (event.detail && pressedWithPopover && !pressedWithPopover.contains(event.target)) {
    event.preventDefault()
    event.stopPropagation()
  }
}, true)
