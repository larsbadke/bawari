<div id="informationen">
    <div class="container container-big">
        <div class="links_box">
            <?php foreach (get_field('links', 'option') as $link): ?>
                <a href="<?php echo $link['link']['url']; ?>">
                    <img style="height: 60px" src="<?php echo $link['icon']['url']; ?>" alt="">
                    <span class="title"><?php echo $link['link']['title']; ?></span>
                    <img class="arrow" src="/wp-content/themes/bawari/images/Pfeil_Leistungen_white.svg">

                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container container-small">
        <div id="sprechstunden">
            <div>
                <span>UNSERE SPRECHSTUNDEN</span>
            </div>
            <div>
                <div class="d-xl-none mb-2">UNSERE SPRECHSTUNDEN</div>
                <table>
                    <tbody>
                    <?php foreach (get_field('sprechzeiten', 'option') as $sprechzeiten): ?>
                        <tr>
                            <td><?php echo $sprechzeiten['tag']; ?></td>
                            <td><?php echo $sprechzeiten['uhrzeit']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="mt-4">(und nach Vereinbarung)</div>

            </div>
            <div class="last">
                <div>
                    Im Notfall:
                </div>
                <div>
                    <div>
                        <img id="notdienst" src="/wp-content/themes/bawari/images/Logo_Apotheken-Notdienst-NRW.svg" alt="Notdienst Logo_Apotheken">
                    </div>
                    <div>
                        <img id="notruf" src="/wp-content/themes/bawari/images/Notruf_116-117.png" alt="Notruf">
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>

    #informationen #sprechstunden{
        background: url('/wp-content/themes/bawari/images/Verlauf_Kasten_Sprechstunden.gif');
        color: white;
        background-size: cover;
        display: flex;
        padding: 30px 30px;
        transform: translateY(-30px);
    }

    #informationen #sprechstunden > div:first-of-type{
        width: 25%;
    }


    #informationen #sprechstunden tr td:first-of-type{
        padding-right: 10px;
    }

    #informationen #sprechstunden > div:nth-of-type(2){
        width: 40%;
    }

    #informationen #sprechstunden > div.last{
     display: flex;
        width: 30%;
        justify-content: space-between;
    }

    #informationen #sprechstunden > div.last > div:first-of-type{
        width: 150px;
    }

    #informationen #sprechstunden > div.last > div:last-of-type{
      text-align: right;
    }

    #notdienst{
        width: 220px;
        transform: translateY(-10px);
    }

    #notruf{
        width: 160px;
        margin-top: 0px;
    }

    @media (max-width: 1200px) {
        #informationen #sprechstunden > div:first-of-type{
            display: none;
        }

        #informationen #sprechstunden > div:nth-of-type(2){
            width: 60%;
        }

        #informationen #sprechstunden > div.last{

            width: 40%;

        }

        #informationen #sprechstunden > div.last > div:last-of-type {
            text-align: left;
        }

        #notdienst {
            transform: translateY(-0px);
            margin-top: 10px;
        }

        #notruf{
            margin-left: 56px;

        }
    }

    @media (max-width: 768px) {
        #informationen #sprechstunden {
           flex-direction: column;
            padding: 15px;
        }

        #informationen #sprechstunden > div{

            width: 100% !important;

        }

        #informationen #sprechstunden > div.last {
            display: block;
            margin-top: 20px;
        }
    }

    #informationen .links_box {

        background: #40c0f1;
        display: flex;
        padding: 30px 30px 50px 30px;
        justify-content: space-between;
    }

    #informationen .links_box a {
        display: block;
        width: 33.33%;
        text-align: center;
        color: white;
        border-right: 1px solid white;
        font-weight: 300;
        padding: 30px 30px;
    }

    #informationen .links_box a:last-of-type {
        border-right: 0px solid white;
    }

    #informationen .title {
        display: block;
        margin: 10px 0;
    }

    #informationen .arrow {
        height: 25px
    }

    @media (max-width: 768px) {
        #informationen .links_box {
           flex-direction: column;
        }

        #informationen .links_box a {
            display: block;
            width: 100%;
            border-right: 0px solid white;
        }
    }

</style>