# FABtotum Laser G-code Generator

**[English](#english) · [Italiano](#italiano)**

![Screenshot](docs/screenshot.png)

---

## English

A FABUI plugin that turns **images (JPG/PNG)** and **text** into G-code for the **FABtotum Laser Head**. It saves the result straight into your projects as a **laser job**, ready for the standard engraving wizard.

It replaces the **CAM Toolbox**, which stopped working when FABtotum closed: that tool needed a subscription code and a FABtotum cloud service that no longer exists. Everything here runs locally on your printer, with no account and no internet connection.

### Features

- **Image or text**: load a JPG/PNG, or type multi-line text and pick the font, bold/italic and alignment. You can also load your own `.ttf`/`.otf` font.
- **Size in mm** and resolution from 0.05 to 0.3 mm per line.
- **Three modes**: black and white (threshold), greyscale (power levels) and dithering (for photos). Brightness, contrast and invert controls.
- **Material profiles**: wood (tested values), paper/cardboard and painted aluminium (original FABtotum values). Power, speed, passes and bidirectional engraving are all adjustable.
- **Live preview** with estimated time, line count, file size and a warning if the job exceeds the work area.
- **Save to FABtotum**: writes the file, registers it in the FABUI database as `print_type = laser`, attaches it to a new or existing project, stores a preview image, and opens the engraving wizard.
- **Italian / English** interface.

### Requirements

- FABtotum Personal Fabricator with the **Laser Head**
- **FABUI Colibri 1.x** (the version with plugin support)
- The official **FABtotum laser plugin** (`fab_laser`, preinstalled), which provides the engraving wizard

### Installation

1. Download `fab_lasergen-1.1.0.zip` from [Releases](https://github.com/masieroa/fabtotum-laser-gcode-generator/releases) (or from the `release/` folder).
2. In FABUI open **Plugins → Add new**, upload the zip, then **activate** it.
3. A new menu item appears under **Make → Laser G-code generator**.

To update, deactivate and remove the old version first, then install the new zip.

### Usage

1. Open **Make → Laser G-code generator**.
2. Load an image or type your text, set the size and choose a material profile.
3. Check the preview, then click **Save to the FABtotum as a laser job**.
4. Click **Go to engraving**: the engraving wizard opens with your file already selected.

The generated G-code uses the job origin as its **bottom-left corner**: the point where you position the head in the wizard.

There is also a **standalone version** (`standalone/laser-gcode-generator.html`) that you can open in any browser to create and download G-code without the printer. You then upload the `.gcode` file to a project as usual: FABUI recognises it as a laser job by itself.

### Focus calibration (important)

If the laser shows only a white/violet light and leaves no mark, it is almost always **out of focus**.

1. In the wizard's *Get Ready* step, lower Z until the head is about **1 mm** from the material (a folded sheet of paper is a handy spacer).
2. Tick **Go to focus point**. The head moves away by the **Z focusing distance** set for the head (default **2 mm**).
3. Run `test-files/focus_test.gcode`. It burns 13 lines from Z −1.5 to +1.5 mm around the current focus, in 0.25 mm steps. The longest line is Z 0. The medium lines are −1 and +1 mm.
4. Find the **thinnest, darkest** line and count how far it is from the longest one (each line = 0.25 mm).
5. Set **Maintenance → Heads & Modules → Laser Head → settings → Laser → Z focusing distance** to `2 + offset`. Example: two lines above the longest one → 2.5 mm.

Quick manual check from the Jog console:

```
M61 S20      ; low power, pointer
             ; raise Z in 0.5 mm steps until the dot is smallest
M61 S255     ; full power
G4 P2000     ; wait 2 s
M62          ; laser off
```

Then run `test-files/power_speed_test.gcode` to choose power and speed for your material. It burns 4 stationary dots (0.2 to 2 s) and a grid of power 255/180/100 × speed 300/600/1000/1500 mm/min.

Always wear the **laser safety glasses** and keep the cover closed.

### Tested values

| Material | Mode | Power | Speed | Resolution |
|---|---|---|---|---|
| Wood (plywood) | Black and white | S255 | 750 mm/min | 0.1 mm |

If you get good results with other materials, please open an issue or a pull request and share your values.

### Technical notes

- Laser commands follow the FABlin firmware: `M61 S<0-255>` (wait for moves to finish, then set power), `M62` (laser off). `M61` is used rather than `M60` because FABlin does not synchronise laser power with motion. As a result the head pauses briefly at every power change, which is most noticeable in greyscale mode.
- The engraving wizard (`fab_laser`) already sets the origin, goes to the focus point and turns the laser off at the end, so the generated file never moves Z.
- FABUI classifies an uploaded `.gcode` as *laser* when it finds `M60`/`M61`/`M62` in the first lines and no `M3`/`M4`.

### License and disclaimer

[GPL-3.0](LICENSE) © Alessandro Masiero.
Not affiliated with FABtotum. FABtotum is a trademark of its respective owner. Laser engraving involves fire and eye-safety risks: use it at your own risk and never leave the machine unattended.

---

## Italiano

Plugin per la FABUI che trasforma **immagini (JPG/PNG)** e **testi** in G-code per la **Laser Head FABtotum**. Salva il risultato direttamente nei progetti come **lavoro laser**, pronto per il normale wizard di incisione.

Sostituisce il **CAM Toolbox**, che non funziona più da quando FABtotum ha chiuso: richiedeva un codice di abbonamento e un servizio cloud FABtotum che non esiste più. Qui tutto gira in locale sulla stampante, senza account e senza connessione a internet.

### Funzioni

- **Immagine o testo**: carichi un JPG/PNG, oppure scrivi un testo su più righe scegliendo font, grassetto/corsivo e allineamento. Puoi anche caricare un tuo font `.ttf`/`.otf`.
- **Dimensioni in mm** e risoluzione da 0,05 a 0,3 mm per riga.
- **Tre modalità**: bianco e nero (soglia), scala di grigi (livelli di potenza) e retinatura per le foto. Ci sono anche luminosità, contrasto e inverti.
- **Profili materiale**: legno (valori verificati), carta/cartone e alluminio verniciato (valori originali FABtotum). Potenza, velocità, passate e incisione bidirezionale sono regolabili.
- **Anteprima** con tempo stimato, numero di righe, dimensione del file e avviso se superi l'area di lavoro.
- **Salva nella FABtotum**: scrive il file, lo registra nel database della FABUI come `print_type = laser`, lo collega a un progetto nuovo o esistente, salva un'anteprima e apre il wizard di incisione.
- Interfaccia **italiano / inglese**.

### Requisiti

- FABtotum Personal Fabricator con **Laser Head**
- **FABUI Colibri 1.x** (la versione con i plugin)
- Il **plugin laser ufficiale FABtotum** (`fab_laser`, già installato), che fornisce il wizard di incisione

### Installazione

1. Scarica `fab_lasergen-1.1.0.zip` dalle [Release](https://github.com/masieroa/fabtotum-laser-gcode-generator/releases) (o dalla cartella `release/`).
2. Nella FABUI vai su **Plugins → Add new**, carica lo zip e **attivalo**.
3. Compare la voce **Make → Laser G-code generator**.

Per aggiornare, disattiva e rimuovi prima la versione vecchia, poi installa lo zip nuovo.

### Uso

1. Apri **Make → Laser G-code generator**.
2. Carica un'immagine o scrivi un testo, imposta le dimensioni e scegli il profilo materiale.
3. Controlla l'anteprima e clicca **Salva nella FABtotum come lavoro laser**.
4. Clicca **Vai all'incisione**: si apre il wizard con il file già selezionato.

Il G-code generato usa come **angolo in basso a sinistra** il punto in cui posizioni la testina nel wizard.

C'è anche una **versione autonoma** (`standalone/laser-gcode-generator.html`) da aprire in un browser qualsiasi, per creare e scaricare il G-code senza la stampante. Poi carichi il `.gcode` in un progetto come al solito: la FABUI lo riconosce da sola come lavoro laser.

### Calibrazione del fuoco (importante)

Se il laser fa solo una luce bianca/viola e non lascia segni, quasi sempre è **fuori fuoco**.

1. Nel passo *Get Ready* del wizard abbassa Z finché la testina è a circa **1 mm** dal materiale (un foglio piegato fa da spessore).
2. Spunta **Go to focus point**. La testina si allontana della **Z focusing distance** impostata per la testa (predefinita **2 mm**).
3. Lancia `test-files/focus_test.gcode`. Incide 13 linee da Z −1,5 a +1,5 mm attorno al fuoco attuale, a passi di 0,25 mm. La linea più lunga è Z 0. Le due medie sono −1 e +1 mm.
4. Trova la linea **più sottile e scura** e conta di quante posizioni dista da quella lunga (ogni linea = 0,25 mm).
5. Imposta **Maintenance → Heads & Modules → Laser Head → impostazioni → Laser → Z focusing distance** a `2 + differenza`. Esempio: due linee sopra quella lunga → 2,5 mm.

Prova veloce dalla console del Jog:

```
M61 S20      ; potenza bassa, puntatore
             ; alza Z a passi di 0,5 mm finché il punto è più piccolo
M61 S255     ; piena potenza
G4 P2000     ; attende 2 s
M62          ; laser spento
```

Poi lancia `test-files/power_speed_test.gcode` per scegliere potenza e velocità sul tuo materiale. Incide 4 punti da fermo (da 0,2 a 2 s) e una griglia di potenze 255/180/100 × velocità 300/600/1000/1500 mm/min.

Usa sempre gli **occhiali protettivi** e tieni il coperchio chiuso.

### Valori verificati

| Materiale | Modalità | Potenza | Velocità | Risoluzione |
|---|---|---|---|---|
| Legno (compensato) | Bianco e nero | S255 | 750 mm/min | 0,1 mm |

Se ottieni buoni risultati con altri materiali, apri una issue o una pull request con i tuoi valori.

### Note tecniche

- I comandi laser sono quelli del firmware FABlin: `M61 S<0-255>` (attende la fine dei movimenti, poi imposta la potenza) e `M62` (spegne il laser). Si usa `M61` e non `M60` perché FABlin non sincronizza la potenza con il movimento. Per questo la testina si ferma un attimo a ogni cambio di potenza, cosa che si nota soprattutto in scala di grigi.
- Il wizard di incisione (`fab_laser`) imposta già l'origine, va al punto di fuoco e spegne il laser a fine lavoro, quindi il file generato non muove mai Z.
- La FABUI classifica un `.gcode` caricato come *laser* quando trova `M60`/`M61`/`M62` nelle prime righe e nessun `M3`/`M4`.

### Licenza e avvertenze

[GPL-3.0](LICENSE) © Alessandro Masiero.
Progetto non affiliato a FABtotum. FABtotum è un marchio dei rispettivi proprietari. L'incisione laser comporta rischi di incendio e per la vista: usalo a tuo rischio e non lasciare mai la macchina incustodita.
