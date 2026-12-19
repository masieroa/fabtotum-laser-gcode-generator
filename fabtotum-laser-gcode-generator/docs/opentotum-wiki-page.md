# Laser G-code Generator (CAM Toolbox replacement)

*Italiano più sotto.*

Since FABtotum closed, the **CAM Toolbox** in FABUI no longer works: it needs a subscription code and a FABtotum cloud service that is gone. Without it, FABUI cannot turn images or text into laser G-code.

**[fab_lasergen](https://github.com/masieroa/fabtotum-laser-gcode-generator)** is a free FABUI plugin (GPL-3.0) that fills this gap. It runs entirely on the printer:

- converts **JPG/PNG images** and **text** (any font) into Laser Head G-code (`M61`/`M62`), in black and white, greyscale or dithering;
- shows a live preview with the estimated time;
- saves the file into a project as a **laser job** and opens the standard engraving wizard.

**Install:** download `fab_lasergen-x.y.z.zip` from the [releases](https://github.com/masieroa/fabtotum-laser-gcode-generator/releases), then go to FABUI → Plugins → Add new → upload → activate. It appears under **Make → Laser G-code generator**. It requires FABUI Colibri 1.x.

**Laser only shows light and doesn't burn?** It is almost always the focus. In the wizard, bring the head to ~1 mm from the material and tick *Go to focus point*. Then calibrate **Z focusing distance** (Maintenance → Heads & Modules → Laser Head) with the `focus_test.gcode` file in the repository. A `power_speed_test.gcode` file helps you choose power and speed for each material. Full instructions are in the [README](https://github.com/masieroa/fabtotum-laser-gcode-generator#focus-calibration-important).

Tested on plywood: S255, 750 mm/min, 0.1 mm. Please share your values for other materials!

See also: [[Imagescan, a G-Code generator for laser head|Imagescan-a-G-Code-generator-for-laser-head]] (standalone Windows program).

---

## Italiano

Da quando FABtotum ha chiuso, il **CAM Toolbox** della FABUI non funziona più: richiede un codice di abbonamento e un servizio cloud FABtotum che non esiste più. Senza, la FABUI non può trasformare immagini o testi in G-code laser.

**[fab_lasergen](https://github.com/masieroa/fabtotum-laser-gcode-generator)** è un plugin gratuito per la FABUI (GPL-3.0) che risolve il problema. Gira interamente sulla stampante:

- converte **immagini JPG/PNG** e **testi** (con qualsiasi font) in G-code per la Laser Head (`M61`/`M62`), in bianco e nero, scala di grigi o retinatura;
- mostra l'anteprima con il tempo stimato;
- salva il file in un progetto come **lavoro laser** e apre il normale wizard di incisione.

**Installazione:** scarica `fab_lasergen-x.y.z.zip` dalle [release](https://github.com/masieroa/fabtotum-laser-gcode-generator/releases), poi FABUI → Plugins → Add new → carica → attiva. Compare in **Make → Laser G-code generator**. Richiede FABUI Colibri 1.x.

**Il laser fa solo luce e non incide?** Quasi sempre è il fuoco. Nel wizard porta la testina a ~1 mm dal materiale e spunta *Go to focus point*. Poi calibra **Z focusing distance** (Maintenance → Heads & Modules → Laser Head) con il file `focus_test.gcode` del repository. Il file `power_speed_test.gcode` aiuta a scegliere potenza e velocità per ogni materiale. Le istruzioni complete sono nel [README](https://github.com/masieroa/fabtotum-laser-gcode-generator#calibrazione-del-fuoco-importante).

Verificato su compensato: S255, 750 mm/min, 0,1 mm. Condividi i tuoi valori per altri materiali!
