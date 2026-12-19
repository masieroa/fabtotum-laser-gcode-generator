; FABtotum Laser Head - focus test / test di messa a fuoco
; 13 lines, 3 mm apart. From the bottom: Z from -1.50 to +1.50 mm relative to the current focus point (0.25 mm steps)
; Longest line = Z 0 (current focus). Medium lines = -1 and +1 mm
; 13 linee a 3 mm. Dal basso: Z da -1.50 a +1.50 mm rispetto al fuoco attuale. Linea piu lunga = Z 0
; https://github.com/masieroa/fabtotum-laser-gcode-generator
G90
G21
M62
; line 1: Z -1.50
G0 Z-1.5 F1000
G0 X10 Y0 F10000
M61 S255
G1 X40 F1500
M62
; line 2: Z -1.25
G0 Z-1.25 F1000
G0 X10 Y3 F10000
M61 S255
G1 X40 F1500
M62
; line 3: Z -1.00
G0 Z-1 F1000
G0 X5 Y6 F10000
M61 S255
G1 X40 F1500
M62
; line 4: Z -0.75
G0 Z-0.75 F1000
G0 X10 Y9 F10000
M61 S255
G1 X40 F1500
M62
; line 5: Z -0.50
G0 Z-0.5 F1000
G0 X10 Y12 F10000
M61 S255
G1 X40 F1500
M62
; line 6: Z -0.25
G0 Z-0.25 F1000
G0 X10 Y15 F10000
M61 S255
G1 X40 F1500
M62
; line 7: Z +0.00
G0 Z0 F1000
G0 X0 Y18 F10000
M61 S255
G1 X40 F1500
M62
; line 8: Z +0.25
G0 Z0.25 F1000
G0 X10 Y21 F10000
M61 S255
G1 X40 F1500
M62
; line 9: Z +0.50
G0 Z0.5 F1000
G0 X10 Y24 F10000
M61 S255
G1 X40 F1500
M62
; line 10: Z +0.75
G0 Z0.75 F1000
G0 X10 Y27 F10000
M61 S255
G1 X40 F1500
M62
; line 11: Z +1.00
G0 Z1 F1000
G0 X5 Y30 F10000
M61 S255
G1 X40 F1500
M62
; line 12: Z +1.25
G0 Z1.25 F1000
G0 X10 Y33 F10000
M61 S255
G1 X40 F1500
M62
; line 13: Z +1.50
G0 Z1.5 F1000
G0 X10 Y36 F10000
M61 S255
G1 X40 F1500
M62
G0 Z0 F1000
G0 X0 Y0 F10000
M62
; end
