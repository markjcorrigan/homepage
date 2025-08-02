<homepage>


    <div class="container" align="center">


        {{--        <style>--}}
        {{--            /* Make the image fully responsive */--}}

        {{--            body {--}}
        {{--                /*     background-color: #c2e8fc !important; */--}}
        {{--            }--}}

        {{--            .customcolor {--}}
        {{--                /*  background-color: #c2e8fc !important; */--}}
        {{--                background-color: #fff !important;--}}
        {{--            }--}}

        {{--            .customcolorwhite {--}}
        {{--                background-color: #fff !important;--}}
        {{--            }--}}




        {{--            .carousel {--}}


        {{--                /* background-color: #c2e8fc !important; */--}}
        {{--                background-color: #fff !important;--}}
        {{--            }--}}




        {{--            .card-body {--}}
        {{--                /*      background-color: #c2e8fc !important; */--}}
        {{--                background-color: #fff !important;--}}

        {{--            }--}}





        {{--            .carousel-indicators {--}}
        {{--                position: absolute;--}}
        {{--                bottom: -35px;--}}
        {{--                /*              background-color: #c2e8fc !important; */--}}
        {{--                background-color: #fff !important;--}}
        {{--            }--}}

        {{--            .carousel-indicators li {--}}
        {{--                width: 10px;--}}
        {{--                height: 10px;--}}
        {{--                border-radius: 100%;--}}
        {{--                background-color: #040404;--}}
        {{--            }--}}

        {{--            }--}}




        {{--            .navbar {--}}
        {{--                position: relative;--}}
        {{--                width: 100%;--}}
        {{--                z-index: 10;--}}
        {{--                max-width: 100%;--}}
        {{--            }--}}
        {{--            /* carousel */--}}
        {{--            /*active slide indicator */--}}

        {{--            .carousel-indicators .active {--}}
        {{--                background: #fff none repeat scroll 0 0;--}}
        {{--                border: 4px solid #040404;--}}
        {{--            }--}}

        {{--            .alignright {--}}
        {{--                text-align: right;--}}
        {{--                width: 30px;--}}
        {{--            }--}}

        {{--            .alignleft {--}}
        {{--                width: 30px;--}}
        {{--                height: 30px;--}}
        {{--            }--}}

        {{--            .aligncenter {--}}
        {{--                text-align: center;--}}
        {{--                width: 260px;--}}
        {{--            }--}}


        {{--            .pin {}--}}

        {{--            .target {--}}
        {{--                border: 2px solid black;--}}
        {{--                display: inline-block;--}}
        {{--            }--}}

        {{--            .verticalalign {--}}
        {{--                vertical-align: bottom;--}}
        {{--            }--}}


        {{--            video {--}}

        {{--                width: 100%    !important;--}}


        {{--            }--}}


        {{--            @import url('https://fonts.googleapis.com/css?family=Lato:100&display=swap');--}}


        {{--            :root {--}}
        {{--                --text-color: hsla(210, 50%, 85%, 1);--}}
        {{--                --shadow-color: hsla(210, 40%, 52%, .4);--}}
        {{--                --btn-color: hsl(210, 80%, 42%);--}}
        {{--                --bg-color: #141218;--}}
        {{--            }--}}

        {{--            * {--}}
        {{--                box-sizing: border-box;--}}
        {{--            }--}}



        {{--            buttontoilet {--}}
        {{--                position:relative;--}}
        {{--                padding: 10px 20px;--}}
        {{--                border: none;--}}
        {{--                background: none;--}}
        {{--                cursor: pointer;--}}

        {{--                font-family: "source code pro";--}}
        {{--                font-weight: 900;--}}
        {{--                text-transform: uppercase;--}}
        {{--                font-size: 30px;--}}
        {{--                color: var(--text-color);--}}

        {{--                background-color: var(--btn-color);--}}
        {{--                box-shadow: var(--shadow-color) 2px 2px 22px;--}}
        {{--                border-radius: 4px;--}}
        {{--                z-index: 0;--}}
        {{--                overflow: hidden;--}}
        {{--            }--}}

        {{--            buttontoilet:focus {--}}
        {{--                outline-color: transparent;--}}
        {{--                box-shadow: var(--btn-color) 2px 2px 22px;--}}
        {{--            }--}}

        {{--            .right::after, buttontoilet::after {--}}
        {{--                content: var(--content);--}}
        {{--                display: block;--}}
        {{--                position: absolute;--}}
        {{--                white-space: nowrap;--}}
        {{--                padding: 40px 40px;--}}
        {{--                pointer-events:none;--}}
        {{--            }--}}

        {{--            buttontoilet::after{--}}
        {{--                font-weight: 200;--}}
        {{--                top: -30px;--}}
        {{--                left: -20px;--}}
        {{--            }--}}

        {{--            .right, .left {--}}
        {{--                position: absolute;--}}
        {{--                width: 100%;--}}
        {{--                height: 100%;--}}
        {{--                top: 0;--}}
        {{--            }--}}
        {{--            .right {--}}
        {{--                left: 66%;--}}
        {{--            }--}}
        {{--            .left {--}}
        {{--                right: 66%;--}}
        {{--            }--}}
        {{--            .right::after {--}}
        {{--                top: -30px;--}}
        {{--                left: calc(-66% - 20px);--}}

        {{--                background-color: var(--bg-color);--}}
        {{--                color:transparent;--}}
        {{--                transition: transform .4s ease-out;--}}
        {{--                transform: translate(0, -90%) rotate(0deg)--}}
        {{--            }--}}

        {{--            buttontoilet:hover .right::after {--}}
        {{--                transform: translate(0, -47%) rotate(0deg)--}}
        {{--            }--}}

        {{--            buttontoilet .right:hover::after {--}}
        {{--                transform: translate(0, -50%) rotate(-7deg)--}}
        {{--            }--}}

        {{--            buttontoilet .left:hover ~ .right::after {--}}
        {{--                transform: translate(0, -50%) rotate(7deg)--}}
        {{--            }--}}

        {{--            /* bubbles */--}}
        {{--            buttontoilet::before {--}}
        {{--                content: '';--}}
        {{--                pointer-events: none;--}}
        {{--                opacity: .6;--}}
        {{--                background:--}}
        {{--                    radial-gradient(circle at 20% 35%,  transparent 0,  transparent 2px, var(--text-color) 3px, var(--text-color) 4px, transparent 4px),--}}
        {{--                    radial-gradient(circle at 75% 44%, transparent 0,  transparent 2px, var(--text-color) 3px, var(--text-color) 4px, transparent 4px),--}}
        {{--                    radial-gradient(circle at 46% 52%, transparent 0, transparent 4px, var(--text-color) 5px, var(--text-color) 6px, transparent 6px);--}}

        {{--                width: 100%;--}}
        {{--                height: 300%;--}}
        {{--                top: 0;--}}
        {{--                left: 0;--}}
        {{--                position: absolute;--}}
        {{--                animation: bubbles 5s linear infinite both;--}}
        {{--            }--}}

        {{--            @keyframes bubbles {--}}
        {{--                from {--}}
        {{--                    transform: translate();--}}
        {{--                }--}}
        {{--                to {--}}
        {{--                    transform: translate(0, -66.666%);--}}
        {{--                }--}}
        {{--            }--}}



        {{--            .wrap {--}}
        {{--                height:100px;--}}
        {{--                width:200px";--}}
        {{--                display: flex;--}}
        {{--                align-items: center;--}}
        {{--                justify-content: center;--}}
        {{--            }--}}





        {{--        </style>--}}
        <div class="container" align="center">
            <br><br>
            <div>
                <div>
                    <div
                    ">
                </div>
                <div
                " align="center">
                <img class="img-fluid" src="/images/howdoyoudown.png"
                     title="Have you documented and are you managing and optimizing your value chains in your service portfolios?"
                     onmouseover="this.src='/images/itil4game.png'" onmouseout="this.src='/images/howdoyoudown.png'">
            </div>
            <div></div>
        </div>
    </div>
    <br>
    <button class="btn align-center clearfix" type="button" data-toggle="collapse"
            data-target="#collapseperformancestats111" aria-expanded="false" aria-controls="collapseperformancestats">

        <div>
            <div>
                <div></div>
                <div align="center">
                    <img class="img-fluid" src="/images/itilvaluestreams.png">
                </div>
                <div></div>
            </div>
        </div>

    </button>
    <br><br>


    <div class="collapse" id="collapseperformancestats">
        <div class="container">
            <div class="card text-center">
                <h3 class="card-header" align="center">the iTiL 4 Value stream<br>underpinned by software Engineering
                    with Lean, Devops, <a href="/login" target="_blank">TpM</a> or <a href="/login"
                                                                                      target="_blank">apM</a></h3>


                <div class="card-body text-center">


                    <h5><a href="/homesave/resources/itilfouroverview.pdf" target="_blank"
                           title="Click here for a presentation about iTiL 4">Click here for a quick overview of iTiL
                            4<br>and their handling of the Value stream</a></h5>
                    <br>
                    <p>Having worked through the presentation you downloaded from the link directly above, <br>can you
                        see that improvement projects are triggered in the service strategy iTiL lifecycle phase?</p>
                    <p>the above said, ultimately it is all about you being able to "up" your productivity and quality
                        stats<br>
                        (while reducing Risk, Rework and Waste)<br>
                        this goal is achieved by <a href="/login">firming up CM Level 2 processes</a>.</p>
                    <p>Do this for <a href="/?slide=1" target="_blank">traditional project Management processes</a> or
                        <a href="/home/agile">agile processes</a>.<br>then, <a href="/login" target="_blank">with
                            a managed CM Level 2 base
                            firmly in place</a>; reach higher. </p>
                    <p><a href="/?slide=1" target="_blank">Connect the dots here</a> to see touchpoints on your journey
                        towards success.</p>
                </div>
                <div class="card-footer">
                    <h1>bottom line</h1>

                    <h3 align="center"><b>are you a <a href="/gamestats#kkahnli" target="_blank">Kha Khan</a>?</b><br>

                        <a href="/login" target="_blank"><img class="verticalalign img-fluid"
                                                              src="/images/fishsmaller.png"
                                                              title="Click here if you are tired of the chaos!"></a><br>
                        <b>are you tired of the <a href="/login" target="_blank"
                                                   title="Click here for one of the original Chaos Reports.  sound familiar?">Chaos</a>?</b>
                        <br>
                    </h3>
                </div>

            </div>
        </div>
    </div>

    <div align="center"><a href="/laws" target="_blank"><img class="img-fluid" src="/images/itil4gp2.png"
                                                             onmouseover="this.src='/images/itil4gp1.png'"
                                                             onmouseout="this.src='/images/itil4gp2.png'"
                                                             title="Hover for more on iTiL 4 and their Guiding principles from a stepwise perspective or click for the importance of Millars Law"></a>
    </div>
    <br>

    <button class="btn align-center clearfix" type="button" data-toggle="collapse" data-target="#collapsecapmatlvl11111"
            aria-expanded="false" aria-controls="collapsecapmatlvl">
        <div>
            <div class=" d-flex justify-content-center">
                <div
                "><a href="/pin"
                     title="Move the pin through the Capability Maturity Levels improvement gateway and hit the target.  bottom line: according to Deming:  Focus on the process and not the outcome of the process!  if you cannot describe what you are doing as a process you do not know what you are doing! "><img
                        id="pin" class="img-fluid" style="z-index:100" src="/images/pinsmaller.png" alt="pin"></a></div>
            <div
            "><img alt=""
                   title="Log on and click the gateway to see why Capability Maturity Level 2 is where you have to be in order to up your game stats and also to stop the chaos.  CM Level 2 is the firm base needed for CM L3, 4 and 5!"
                   class="img-fluid" src="/images/gatewayflat.png" onmouseover="this.src='/images/gateway.png'"
                   onmouseout="this.src='/images/gatewayflat.png'"></div>
        <div
        "><a href="/cmmi"><img id="target" class="img-fluid"
                               title="Click the target for the project management and other processes to maintain and improve up to Capability Maturity Level 5"
                               src="/images/targetsmall.png" alt="target"></a></div>
        </div>
        </div>
        </div>
    </button>
    <div class="collapse" id="collapsecapmatlvl">
        <div class="container">
            <div class="card text-center">
                <h5 class="card-header" align="center"></h5>
                <div class="card-body text-center">
                    <h5 align="center">achieve business Value through productivity and quality
                        improvements<br>
                        off the stable base of project process Management <br>
                        (<a href="/?slide=1">traditional</a> or <a href="/home/agile"> agile</a>) <br>
                        at Capability Maturity Model Level 2 <br>(+ software Engineering (Dev), services and acquisition
                        processes above CM L2)</h5>

                    <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                        "collapse" data-target="#collapsepractice" aria-expanded="false" aria-controls=
                                "collapsepractice">process Focus<br><img class="img-fluid" src="/images/unlock.png"
                                                                         title="Read the quotes from Dr Deming here to understand that a focus on processes is the only sure way to escape Capability Maturity Level 1 and below, in order to increase productivity an quality at CM L2 and above.">
                        <br>productivity & quality
                    </button>
                    <br>
                    <br>
                    <div class="collapse" id="collapsepractice">
                        <div class="container">
                            <div class="card text-center">
                                <h5 class="card-header" align="center"></h5>
                                <div class="card-body text-center">

                                    <div>
                                        <div>
                                            <div>
                                                <div
                                                ">
                                            </div>
                                            <div
                                            " ><img class="img-fluid" title="" src="/images/demingone.jpg"
                                                    onmouseover="this.src='/images/demingtwo.jpg'"
                                                    onmouseout="this.src='/images/demingthree.jpg'" title="">
                                        </div>

                                        <div
                                        "><p align="center"><i><b>Hover your mouse over the Deming image above</b>.</i>
                                        </p>
                                        <p align="left"><a href="/cmmi" target="_blank">CM Level 2+,</a> differentiated
                                            from CM L1 per the CM table below, is all about process Focus for
                                            productivity and quality improvements; as opposed to "just do it now" -
                                            heroics. Deming's philosophy above is the wisdom behind much of the <a
                                                href="/?slide=5">Capability Maturity Model integrated from Carnegie
                                                Mellon university</a> summarized (for software Development processes) in
                                            the table below.</p>
                                        <p><a href="/redbeads" target="_blank">Click here for Dr. Deming's Red bead
                                                Experiment</a>.<br>
                                            this is an essential concept to learn if you aim for higher levels of <a
                                                href="/gamestats" target="_blank">productivity</a> and quality and to be
                                            agile and lean.</p>
                                        <h3>
                                            Remember (per Deming's Red bead Experiment) a process can be stable, in
                                            control and be producing defective items 100% of the time!</h3></div>
                                </div>
                            </div>
                        </div>


                        {{--                                        <div >--}}
                        {{--                                            <div>--}}
                        {{--                                                <div >--}}
                        {{--                                                    <div></div>--}}
                        {{--                                                    <div>--}}


                        {{--                                                    </div>--}}
                        {{--                                                    <div></div>--}}
                        {{--                                                </div>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}


                    </div>
                    {{--                                    <div class="card-footer">--}}

                    {{--                                    </div>--}}
                </div>


                <h5>PMWay is all about ideas<br>to improve your <a href="/home/gamestats">game stats</a></h5>
                <img class="img-fluid" src="/images/cmmproject2plus.png"
                     onmouseover="this.src='/images/cmmproject2plusshadedbezelled.png'"
                     onmouseout="this.src='/images/cmmproject2plus.png'"
                     title="Register with pMWay and let me help you find your way">
                <p align="left">
                    <a href="/pin" target="_blank"
                       title="Where is your game at. Drag the pin with your mouse upwards to the Capability Maturity model or click the pin to take the test"><img
                            alt="" id="pin" height="144" src="/images/pinlarge.png" width="152"></a>i.e. can you pin
                    down where is your game is currently at?</p>
                <br>
                <h5 align="center">if you think the game has changed from traditional project Management to agile
                    project Management<br>
                    i suggest you are wrong!</h3>
                    <p>at 1000 feet up, looking down, all projects follow the same essential approach illustrated
                        below</p>
                    <p><small>Remember that a project, stage, phase or iteration should all qualify to fall under this
                            definition of what is a project? it's a temporary endeavor undertaken to create a unique
                            product, service or result. a project is temporary in that it has a defined beginning and
                            end in time, and therefore defined scope and resources. ELsE, not monitoring controls, you
                            are out of control!</small></p>
                    <br>


                    <img class="img-fluid" alt="mind the game with TpM and apM - or else" src="/images/tpmapmgap.png">

                    <img class="img-fluid" alt="mind the game with TpM and apM - or else"
                         src="/images/thegamelarger.jpg">

                    <p align="left">in agile (scrum project method for example) the goal is to produce working softare
                        regularly each sprint that meets the user requirement (<a href="/productincrement"
                                                                                  target=_blank"><i><u>the art of
                                    slicing sprint delivery / product increment production</u></i></a>). Requirements
                        are accepted by the team as user stories into the current sprint. therefore the gap in scrum
                        typically, is a 2 week sprint!<br><br><b>Here are some important questions you may want to
                            consider, if your aim is to operate with agility at Capability Maturity Level 2+:<br>
                            <ul align="left">
                                <li>Can the team mind the gap releasing user stories as working software at the end of
                                    each sprint? <br>i.e. <a href="/home/agile?slide=12" target="_blank"><u>From the
                                            agile Manifesto's two key principles which state:<br><br>

                                            <ul>
                                                <li>
                                        </u></a> “Our highest priority is to satisfy the customer through early and
                                    continuous delivery of valuable software”
                                </li>
                                &amp
                                <li>"deliver working software frequently, from a couple of weeks to a couple of months,
                                    with a preference on the shorter timescale"
                                </li>
                            </ul>
                            <br><i>Note: as the scrum method can be used for all types of projects (not just software
                                projects) <a href="/home/snowbird" target="_blank"><u><br>per the last 10 minutes of the
                                        discussion here</u></a> it is suggested that the word "software" can easily be
                                swopped out for the word "value" <br>i.e. (in the agile Manifesto's four value
                                propositions:<br> We are uncovering better ways of developing software by doing it and
                                helping others do it.<br><a href="/home/agile?slide=12" target="_blank"><u>through this
                                        work we have come to value:...</u></a>)</i></li>
                            <li>Essentially, are the team a <a href="/images/doneandundone.jpg" target="_blank">done or
                                    undone</a> scrum team?
                            </li>
                            <li>if an undone scrum team, are they dealing with more and more <a
                                    href="/images/undonescrum.jpg" target="_blank">undone work</a> piling up sprint
                                after sprint?
                            </li>
                            <li>What is this doing to the projects budget from an <a href="/images/tcpi.jpg"
                                                                                     target="_blank">Earned Value well
                                    managed</a> perspective?
                            </li>
                            <li>if the above points (and more) are not appreciated then agile will be "FRaGiLE,"
                                "WaGiLE" (Waterfall agile)" and "aiNO" (agile in Name Only) and (there is a very good
                                probability that) the team will be operating heroically at Capability Maturity Level 1!
                            </li>
                            </ul></b></p>
                    <br><h5 align="left">the short answer you are looking for is to look at the CMM model above and find
                        pp and pMC at CM Level 2. these core processes and more are still required for success in
                        traditional project Management and especially in agile project Management.</h5>
                    <p><a href="/homeviewpdf/resources/scrumsafelyfordownload.pdf" target="_blank">also click here for
                            scrum saFely pdf</a></p>


                    <br>


                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn align-center clearfix" type="button"
                                                                      data-toggle="collapse"
                                                                      data-target="#collapseopencarousel1111"
                                                                      aria-expanded="false"
                                                                      aria-controls="collapseopencarousel">
                        <div>
                            <div>
                                <div
                                ">
                            </div>
                            <div
                            " >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img
                                alt="animated GiF of Cogs going around and around to illustrate the idea of processes working together"
                                height="50" src="/images/cogsworking.gif" width="73"
                                title="Log on and click on these cogs to take a 16 slide walkthrough explaining how processes can be used to up your production stats and get you to CM L2+">
                        </div>
                        <div
                        ">
            </div>
        </div>
    </div>


    </button><br><br>
    <div class="collapse" id="collapseopencarousel">
        <div class="container">
            <div class="card text-center">
                <h5 class="card-header" align="center"><a href="/cmmi" target="_blank">Capability Maturity Level 2</a>
                    is
                    essentially all about project Management processes <br>
                    <!--<a href="/home/itilpractices" target="_blank" >--><img class="img-fluid" title="value streams"
                                                                               src="/images/itosmallabove.png"
                                                                               onmouseover="this.src='/images/itosmall.png'"
                                                                               onmouseout="this.src='/images/itosmallabove.png'"
                                                                               title=""><!--</a>--><br>

                    Else operating @ CM L1<!--<br><a href="/?slide=1" target="_blank"><em style="font-size:small">i.e. rush heroically into
pMbOK 6 process #4.3,<br>or <a href="/?slide=12" target="_blank">scrum process #13</a><br>before receiving the tailored outputs required from the previous processes;
<br>be a hero, why don't you!</em>--></h5>
                <div class="card-body text-center customcolor ">

                    <p style="font-size:x-small"><a class="right carousel-control" href="#carousel-example-generic"
                                                    role="button" data-target="#mycarousel" data-slide-to="0"
                                                    title="slide 1: pMbOK (the checklist for project Management professionals)">pMbOK
                            |</a>

                        <a class="right carousel-control" href="#carousel-example-generic" role="button"
                           data-target="#mycarousel" data-slide-to="1"
                           title="slide 2: standards/frameworks Landscape (Can you see that the pMbOK is a standard?)">standards
                            |
                        </a>
                        <a class="right carousel-control" href="#carousel-example-generic" role="button"
                           data-target="#mycarousel" data-slide-to="2"
                           title="slide 3: strategy Wall (formulating strategy (strategic or project plan) is fun but the ability to implement the plan is where running a successful game is at)">strategy
                            |
                        </a>
                        <a class="right carousel-control" href="#carousel-example-generic" role="button"
                           data-target="#mycarousel" data-slide-to="3"
                           title="slide 4: Capability Maturity model with levels (if you are CM Level 1 or ZERO you are nowhere)">CMmodel
                            |
                        </a>
                        <a class="right carousel-control" href="#carousel-example-generic" role="button"
                           data-target="#mycarousel" data-slide-to="4"
                           title="slide 5: Capability Maturity integrated development dashboard (CM Level 2+ is where your game should be at)">CMMiDev

                        </a>
                        <br>
                        <a class="right carousel-control" href="#carousel-example-generic" role="button"
                           data-target="#mycarousel" data-slide-to="5"
                           title="slide 6: people process Technology triad (Can you remove the Red beads?)">ppttriad |

                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel"
                               data-slide-to="6" title="slide 7: Vmodel (Do you Mind the Gap?)"> Vmodel |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="7"
                               title="slide 8: iT infrastructure library version 3 (Do you focus on the iT stack - Technology so your people's processes are optimized?)">iTiL
                                |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="8"
                               title="slide 9: DevOps (Can you actually eat the elephant or is it just talk?">DevOps |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="9"
                               title="slide 10: prince2agile (Left shift from to traditional to agile with governance [Red beads removed by the board!])">prince2a
                                |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="10"
                               title="slide 11: Dynamic systems Development Model (left shift means more risk)">DsDM
                            </a>
                            <br>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="11"
                               title="slide 12: scrum (left shift means even more risk)">scrum |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="12"
                               title="slide 13: scaled agile framework (Can your scrum teams as a program release working software regularly?)">saFe
                                |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="13"
                               title="slide 14: people Capability Maturity Model (agile and traditional require empowered Workgroups)">pCMM
                                |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="14"
                               title="slide 15: Control objectives for information Technology 5 (Cobit is all the previous slides)">Cobit
                                |
                            </a>
                            <a class="right carousel-control" href="#carousel-example-generic" role="button"
                               data-target="#mycarousel" data-slide-to="15" title="slide 16: plan, Do, Check, act">pDCa
                            </a>

                    </p>
                </div>

                <div id="mycarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                    <ol class="carousel-indicators">
                        <li data-target="#mycarousel" data-slide-to="0" title="slide 1: pMbOK" class="active"></li>
                        <li data-target="#mycarousel" data-slide-to="1"
                            title="slide 2: standards frameworks Landscape"></li>
                        <li data-target="#mycarousel" data-slide-to="2" title="slide 3: strategy Wall"></li>
                        <li data-target="#mycarousel" data-slide-to="3"
                            title="slide 4: Capability Maturity Levels"></li>
                        <li data-target="#mycarousel" data-slide-to="4" title="slide 5: CMMi Dev Dashboard"></li>
                        <li data-target="#mycarousel" data-slide-to="5"
                            title="slide 6: people process Technology and Red bead Removal"></li>
                        <li data-target="#mycarousel" data-slide-to="6" title="slide 7: V Model Mind the Gap"></li>
                        <li data-target="#mycarousel" data-slide-to="7" title="slide 8: iTiL"></li>
                        <li data-target="#mycarousel" data-slide-to="8" title="slide 9: DevOps"></li>
                        <li data-target="#mycarousel" data-slide-to="9" title="slide 10: pRiNCE2 agile"></li>
                        <li data-target="#mycarousel" data-slide-to="10" title="slide 11: DsDM"></li>
                        <li data-target="#mycarousel" data-slide-to="11" title="slide 12: scrum"></li>
                        <li data-target="#mycarousel" data-slide-to="12" title="slide 13: saFe"></li>
                        <li data-target="#mycarousel" data-slide-to="13" title="slide 14: people CMM"></li>
                        <li data-target="#mycarousel" data-slide-to="14" title="slide 15: Cobit 5"></li>
                        <li data-target="#mycarousel" data-slide-to="15" title="slide 16: pDCa"></li>

                    </ol>

                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active" align="center">

                            <div class="container-flex" style="max-width:70%;">

                                <h5><b>Your "body of Knowledge" Gateway</b></h5>

                                <map id="imgmap0" name="imgmap0">
                                    <area coords="58, 53, 339, 351" href="/home/demoitto" shape="rect"
                                          title="Click here for a quick demo">
                                </map>
                                <!--<img class="img-fluid" alt="" src="/images/dashheadsmaller.png"  >-->
                                <img alt="" class="img-fluid" style="z-index:1" src="/images/dashheadflat.png"
                                     onmouseover="this.src='/images/dashheadraised.png'"
                                     onmouseout="this.src='/images/dashheadflat.png'">
                                <br>

                                <map id="imgmap4" name="imgmap4">
                                    <area alt="" coords="130, 110, 250, 209" href="/home/fourone" shape="rect">
                                    <area alt="" coords="250, 110, 367, 208" href="/home/fourtwo" shape="rect">
                                    <area alt="" coords="366, 108, 486, 206" href="/home/fourthree" shape="rect">
                                    <area alt="" coords="484, 108, 601, 159" href="/home/fourfour" shape="rect">
                                    <area alt="" coords="484, 159, 600, 208" href="/home/fourfive" shape="rect">
                                    <area alt="" coords="597, 107, 719, 206" href="/home/foursix" shape="rect">
                                    <area coords="133, 33, 250, 108" href="/home/initiation" shape="rect">
                                    <area alt="" coords="249, 32, 365, 109" href="/home/planning" shape="rect">
                                    <area alt="" coords="367, 31, 482, 109" href="/home/execution" shape="rect">
                                    <area alt="" coords="483, 30, 598, 107" href="/home/monitorandcontrol" shape="rect">
                                    <area alt="" coords="597, 30, 717, 107" href="/home/close" shape="rect">
                                    <area alt="" coords="248, 208, 367, 241" href="/home/fiveone" shape="rect">
                                    <area alt="" coords="248, 240, 366, 270" href="/home/fivetwo" shape="rect">
                                    <area alt="" coords="248, 267, 367, 285" href="/home/fivethree" shape="rect">
                                    <area alt="" coords="248, 283, 366, 302" href="/home/fivefour" shape="rect">
                                    <area alt="" coords="483, 207, 600, 228" href="/home/fivefive" shape="rect">
                                    <area alt="" coords="483, 226, 601, 245" href="/home/fivesix" shape="rect">
                                    <area alt="" coords="247, 302, 366, 339" href="/home/sixone" shape="rect">
                                    <area alt="" coords="249, 338, 367, 366" href="/home/sixtwo" shape="rect">
                                    <area alt="" coords="246, 362, 367, 395" href="/home/sixthree" shape="rect">
                                    <area alt="" coords="246, 391, 368, 421" href="/home/sixfour" shape="rect">
                                    <area alt="" coords="246, 420, 369, 451" href="/home/sixfive" shape="rect">
                                    <area alt="" coords="249, 449, 368, 482" href="/home/sixsix" shape="rect">
                                    <area alt="" coords="482, 304, 603, 351" href="/home/sixseven" shape="rect">
                                    <area alt="" coords="248, 483, 369, 519" href="/home/sevenone" shape="rect">
                                    <area alt="" coords="248, 515, 370, 535" href="/home/seventwo" shape="rect">
                                    <area alt="" coords="248, 531, 367, 565" href="/home/seventhree" shape="rect">
                                    <area alt="" coords="482, 483, 602, 515" href="/home/sevenfour" shape="rect">
                                    <area alt="" coords="249, 566, 367, 622" href="/home/eightone" shape="rect">
                                    <area alt="" coords="364, 564, 483, 621" href="/home/eighttwo" shape="rect">
                                    <area alt="" coords="483, 564, 599, 622" href="/home/eightthree" shape="rect">
                                    <area alt="" coords="246, 619, 366, 722" href="/home/nineone" shape="rect">
                                    <area alt="" coords="365, 622, 485, 657" href="/home/ninetwo" shape="rect">
                                    <area alt="" coords="366, 655, 484, 685" href="/home/ninethree" shape="rect">
                                    <area alt="" coords="364, 681, 487, 719" href="/home/ninefour" shape="rect">
                                    <area alt="" coords="249, 717, 366, 780" href="/home/tenone" shape="rect">
                                    <area alt="" coords="366, 719, 484, 778" href="/home/tentwo" shape="rect">
                                    <area alt="" coords="482, 718, 600, 778" href="/home/tenthree" shape="rect">
                                    <area alt="" coords="248, 779, 368, 814" href="/home/elevenone" shape="rect">
                                    <area alt="" coords="248, 810, 369, 829" href="/home/eleventwo" shape="rect">
                                    <area alt="" coords="249, 825, 365, 869" href="/home/eleventhree" shape="rect">
                                    <area alt="" coords="248, 870, 366, 910" href="/home/elevenfour" shape="rect">
                                    <area alt="" coords="248, 910, 368, 942" href="/home/elevenfive" shape="rect">
                                    <area alt="" coords="483, 777, 600, 818" href="/home/elevensix" shape="rect">
                                    <area alt="" coords="248, 941, 366, 1001" href="/home/twelveone" shape="rect">
                                    <area alt="" coords="365, 942, 482, 1000" href="/home/twelvetwo" shape="rect">
                                    <area alt="" coords="483, 941, 599, 1001" href="/home/twelvethree" shape="rect">
                                    <area alt="" coords="599, 941, 718, 1000" href="/home/twelvefour" shape="rect">
                                    <area alt="" coords="132, 999, 247, 1058" href="/home/thirteenone" shape="rect">
                                    <area alt="" coords="246, 1000, 367, 1058" href="/home/thirteentwo" shape="rect">
                                    <area alt="" coords="364, 997, 483, 1058" href="/home/thirteenthree" shape="rect">
                                    <area alt="" coords="481, 998, 599, 1057" href="/home/thirteenfour" shape="rect">
                                    <area coords="0, 1001, 130, 1058" href="/home/pstakem" shape="rect">
                                    <area coords="1, 107, 131, 208" href="/home/pim" shape="rect">
                                    <area alt="" coords="0, 206, 130, 303" href="/home/psm" shape="rect">
                                    <area alt="" coords="2, 301, 130, 482" href="/home/ptm" shape="rect">
                                    <area alt="" coords="0, 480, 132, 565" href="/home/pcm" shape="rect">
                                    <area alt="" coords="0, 563, 133, 622" href="/home/pqm" shape="rect">
                                    <area alt="" coords="0, 619, 131, 719" href="/home/phrm" shape="rect">
                                    <area alt="" coords="0, 718, 132, 780" href="/home/pcomm" shape="rect">
                                    <area alt="" coords="1, 780, 130, 942" href="/home/prm" shape="rect">
                                    <area alt="" coords="0, 940, 131, 1000" href="/home/ppm" shape="rect">
                                </map>

                                <a href="/home/demoitto">

                                    <img alt="" class="img-fluid" style="z-index:0"
                                         src="/images/mainprocessdashraisednormalflat.png"
                                         onmouseover="this.src='/images/mainprocessdashraisednormalbezelledone.png'"
                                         onmouseout="this.src='/images/mainprocessdashraisednormalflat.png'"
                                         title="Click the hand (process 4.1) to see a demo of the itto dashboard for pMbOK process 4.1"></a>

                                <br>
                                <br>
                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapseinfo" aria-expanded="false"
                                        aria-controls="collapseinfo">the pMbOK 6 Dashboard
                                </button>

                                <div class="collapse" id="collapseinfo">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">
                                                <p>the new project Management body of Knowledge Guide (released
                                                    september 2017)
                                                    <br>is the 'how to do it' checklist for project Management
                                                    professionals.
                                                    <br>Click the image directly below for the pMbOK game, in a
                                                    nutshell.
                                                    <br>
                                                    <a href="/home/thegame" target="_blank"
                                                       title="Click the tile for a larger (more detailed) image of how to play the game">
                                                        <img alt="the game" class="img-fluid" id="game"
                                                             src="/images/theGame.png"></a>
                                                    <br><i><b>if you understand the pMbOK you know this game is the same
                                                            <br>for both traditional and agile project
                                                            Management!</b></i>

                                                    <br><br>the dashboard assists understanding of the pMbOK processes
                                                    (+ &quot;ittos&quot;)
                                                    <br> to help you to pass the pMi exams and run projects better at <a
                                                        href="/cmmi"><strong>Capability
                                                            Maturity Level 2+</strong></a>.
                                                    <br>the pMbOK processes (underpinned by the latest thinking found in
                                                    the <i>
                                                        <br>pMi agile Certified practitioner
                                                        (pMi-aCp) qualification </i> and others)
                                                    <br> incorporates <a href="/home/agile"><strong>Lean and
                                                            agile</strong></a> thinking.</p>
                                                <p>Oh, also... do not forget that the pMbOK operates as a standard!
                                                    <br> Check out where it is situated in the greater scheme of things
                                                    <br> as you <b>&quot;<a href="/?slide=2" target="_blank"><u>connect
                                                                the dots</u></a>&quot;</b> below.</p>
                                                <p>a quick note to those <a href="/pin" target="_blank"
                                                                            title="Take the pin test now to see where your game is at">"traditional"
                                                        is not "agile"</a> out there.
                                                    <br>Find process 4.7 on the pMbOK dashboard (Close project or
                                                    phase).
                                                    <br>Did you know that &quot;tailoring&quot; these processes means
                                                    you can run a project phase
                                                    <br>as... wait for it...
                                                    <br><b>&quot;<a href="/home/agile?slide=10"
                                                                    target="_blank"><u>a two week sprint!</u></a>&quot;</b>

                                                    <br>
                                                    <br> Operating thus, as a professional who understands project
                                                    Management process,
                                                    <br>(supported by your Executive [Executive action Team (to EaT
                                                    &quot;<a href="/home/removetheredbeads" target="_blank">the
                                                        red beads,</a>&quot;)])
                                                    <br>using
                                                    <a href="/home/agile?slide=13" target="_blank">
                                                        best selected project methodology</a>,
                                                    <br>there is less chance of dropping the ball.</p>

                                                <img alt="drop the ball" class="img-fluid"
                                                     src="/images/droptheball.png">
                                                <br>
                                                <br><h6><b>bottom line</b></h6>
                                                <p><b>While (when) bEsT pRaCTiCE is understood,
                                                        <br>bEsT pRaCTiCaL (from an agile and lean perspective) can be
                                                        better!</b></p>
                                                <!--<a href="/home/removetheredbeads" target="_blank" title="Click the image to find out how and why to remove the Red beads"><img alt="" class="img-fluid" src="/images/redbeadremoved.png"></a>-->
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br> <br>


                                <a href="/login" target="_blank"
                                   title="Find out about the concepts of Freedoms, barriers and Goals and how they can be made to work together for success">Freedoms,
                                    barriers, Goals</a> and <a href="/images/anyroad.jpg" target="_blank"
                                                               title="Find out that if you do not know what your destination is, any road will take you there.  i.e. anywhere, nowhere!">Destinations</a>


                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5><strong>standards, frameworks and Methodologies etc., by focus area</strong><br>
                                    <em>Note that the pMbOK is a <a
                                            href="https://www.pmi.org/pmbok-guide-standards/foundational"
                                            target="_blank"><b><u>standard</u></b></a>!</em></h5>

                                <p><img class="img-fluid" src="/images/standardsframels.png"></p>


                                <p><img class="img-fluid" src="/images/pptone.png"></p>

                                <p><i>answer the questions about people, process and Technology
                                        from the image above. <br><a
                                            href="/home/index?slide=6">slide #6 </a> has more depth on the p-p-T
                                        triangle (triad).<br>Now answer the questions about Governance and Execution
                                        then click the buttons
                                        below.</i></p>

                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsetimecostquality"
                                        aria-expanded="false" aria-controls="collapsetimecostquality">time, Cost and
                                    quality
                                    <br> the Essence of project Management!
                                </button>

                                <div class="collapse" id="collapsetimecostquality">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center">Can you find time (schedule), Cost,
                                                scope <br>Knowledge areas
                                                <br><a href="/?slide=1"><u>on the pMbOK 6 Dashboard</u></a>?<br>Do you
                                                know that quality <br>is tied
                                                closely to (is a result of)<br> these three dimensions.<br>What about
                                                Resources and Risk?<br>Where do they
                                                fit into the picture?</h5>
                                            <div class="card-body text-center">

                                                <img alt="time Cost scope and quality" class="img-fluid"
                                                     src="/images/timecostquality.png">
                                                <br>
                                                <br>
                                                <img alt="" class="img-fluid" src="/images/6%20constraints.jpg">
                                                <br>
                                                <p>Here is the game!
                                                    <br> Can you see it?</p>
                                                <br>
                                                <img alt="Core and Facilitating functions" class="img-fluid"
                                                     src="/images/corefacilitate1.png">

                                            </div>
                                            <div class="card-footer">For <a href="/home/agile?slide=12"><u>agile</u></a>
                                                (<a href="/home/agile?slide=10"><u>scrum</u></a> or <a
                                                    href="/home/agile"><u>other
                                                        agile methods</u></a>) the game is to release value sprint by
                                                sprint!

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsegovernance" aria-expanded="false"
                                        aria-controls="collapsegovernance">under Control?
                                </button>

                                <div class="collapse" id="collapsegovernance">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h3 class="card-header" align="center">Governance and Execution</h3>
                                            <div class="card-body text-center">

                                                <!-- <img class="img-fluid" src="/images/standardsframels.png" onmouseover="this.src='/images/pptone.png'" onmouseout="this.src='/images/standardsframels.png'">-->

                                                <p><b>Governance</b> (derived from the Latin gubern&#275;re and
                                                    gubernator | gubernum) which means "to steer" and also "a or the
                                                    helmsman."
                                                    <br> Essentially to steer could be that of a boat, a horse drawn
                                                    carriage, a horse or project etc.
                                                    <br> Other words derived from the above: governor, navigator, pilot,
                                                    administrator rudder, helm (and figuratively) a leader, leadership.

                                                    <br><b>Execution</b> (derived from the Latin executio which means
                                                    "accomplishment&quot; or &quot;fulfillment") is all about
                                                    professional ability and tight management to produce results!
                                                </p>
                                                <img alt="horse race" class="img-fluid"
                                                     src="/images/horsewellridden.png">

                                                <h5>are your projects under control?<br>Control at its very essence is
                                                    the ability to start, Change,
                                                    stop.<br>
                                                    i.e. when you stop changing have you produced planned value? <br>
                                                </h5>

                                                <p>unlike business as usual (bau) a project is a temporary undertaking!
                                                    <br>in essence, via the project, you are <a href="/vmodel"
                                                                                                target="_blank"><u>jumping
                                                            a gap</u></a> from one baseline to a new (improved) baseline
                                                    (destination, goal etc.).</p>

                                                <p><b>planning</b> and <b>Monitoring and Control</b> on either side of
                                                    <b>Execution</b> ensures delivery and ultimately accountability to
                                                    stakeholders.
                                                    <br> Can you find the <b>planning</b>,
                                                    <b>Execution</b> and <b>Monitoring and Control</b> process Groups
                                                    <br>on the <a href="/?slide=1" target="_blank"><u>pMbOK
                                                            dashboard?</u></a>
                                                    <br>if interested <a href="/?slide=16"><u>slide #16</u></a> has more
                                                    information about how pDCa fits into this picture.
                                                    <br>
                                                </p>

                                            </div>
                                            <div class="card-footer">(<a href="/home/agile?slide=12" target="_blank"><u>the
                                                        agile debate
                                                        notwithstanding...</u></a>)
                                                <br>projects being managed for value are either reined and under control
                                                (delivering results)
                                                <br>or they are not.
                                                <br>
                                                <img alt="out of control" class="img-fluid" src="/images/horse.png"
                                                     onmouseover="this.src='/images/horseoutofcontrol.jpg'"
                                                     onmouseout="this.src='/images/horse.png'"
                                                     title="How under control is your project really?">

                                                <br>
                                                <br>

                                                <button class="btn btn-primary align-center clearfix" type="button"
                                                        data-toggle="collapse" data-target="#collapsescrumgovernance"
                                                        aria-expanded="false" aria-controls="collapsescrumgovernance">
                                                    Governance for agile's scrum?
                                                </button>

                                                <div class="collapse" id="collapsescrumgovernance">
                                                    <div class="container">
                                                        <div class="card text-center">
                                                            <h5 class="card-header" align="center"></h5>
                                                            <div class="card-body text-center">

                                                                <img alt="" title="scrum governance" class="img-fluid"
                                                                     src="/images/scrumgovernance.png">
                                                                <p><a href="/home/scrumvaluemodel#demoapproved"
                                                                      target="_blank">Click here for more on this</a> if
                                                                    interested.</p>

                                                            </div>
                                                            <div class="card-footer">
                                                                above page from scrum for Dummies 2018
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>

                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>
                                    <strong>the strategy Wall</strong>
                                </h5>
                                <img class="img-fluid" src="/images/strategywall850.png" "=" " onmouseover="
                                this.src='/images/legobrickbox.png' " onmouseout="
                                this.src='/images/strategywall850.png' " ">
                                <br>
                                <br>
                                <p align="center"><i>Click the image
                                        above (to open the pMp CMMi lego brick) <br>and reveal the secret to successful
                                        strategy (and project)
                                        implementation.</i></p>

                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsestrategy" aria-expanded="false"
                                        aria-controls="collapsestrategy">strategy
                                </button>

                                <div class="collapse" id="collapsestrategy">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">
                                                <p align="left">Do you know that many formulated strategies (and
                                                    projects) fail in implementation.&nbsp; Have you found using
                                                    balanced scorecard (in itself) has not been that successful?
                                                    <br>
                                                    <br>Did you see the pMp and CMMi lego brick (at the top right of the
                                                    image above)?&nbsp; it is to the right of the balanced scorecard,
                                                    enabling it for success.</p>
                                                <p align="left">Make careful note of how to empower these bricks (all
                                                    the bricks in the strategy) at CM Level 2+ per the image below!
                                                    <br>i.e. if strategy plan formulation and implementation is
                                                    attempted under Capability Maturity Level 2 it will surely be a
                                                    failure.</p>
                                                <h5>bottom line:</h5>

                                                <a href="login" target="_blank"><img alt="the pMis" class="img-fluid"
                                                                                     src="/images/engineanimated.gif"
                                                                                     title="Click the image for a paper motivating the project Management information server as sure way to achieve CM Level 2 stability for productivity and quality gains. "></a>
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>

                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>Capability Maturity Levels:</strong></h5>

                                <a href="/cmmi" target="_blank">

                                    <img class="img-fluid" src="/images/cmmproject2plus.png"
                                         onmouseover="this.src='/images/cmmproject2plusshadedbezelled.png'"
                                         onmouseout="this.src='/images/cmmproject2plus.png'"
                                         title="Click the image for more information about Capability Maturity improvements."></a>
                                <p>Note that level 2 is all about pinning down the essential project management
                                    processes.
                                    <br> if you run traditional or agile projects these essential processes will still
                                    apply!</p>
                                <a href="/pin"
                                   title="Click to pin down your Capability Maturity level now!  Or drag the pin through the gateway and hit the productivity and quality improvement target!"><img
                                        alt="pin" class="img-fluid" id="pintwo" src="/images/pinlarge.png"></a>
                                <br>

                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapserabbithole" aria-expanded="false"
                                        aria-controls="collapserabbithole">Capability Maturity Levels
                                </button>

                                <div class="collapse" id="collapserabbithole">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">

                                                <img class="img-fluid" src="/images/cmmiuplevels.png">
                                                <br>

                                                <hr>
                                                <h4 align="left">&nbsp;<b>CM Level 4 and 5+:</b></h4>
                                                <h5>"based on production stats and Focus on Continual
                                                    improvement."</h5>
                                                <hr>

                                                <h4 align="left">&nbsp;<b>CM Level 3+:</b></h4>
                                                <h5>"process, project, software Engineering
                                                    and support<br>&nbsp;(and especially Risk Management against non
                                                    achievement of the plan) <br>&nbsp;fully installed."</h5>
                                                <hr>
                                                <h4 align="left">&nbsp;<b>CM Level 2+:</b></h4>
                                                <h5>"mainly project (but also some other) processes are understood,
                                                    Tailored,
                                                    applied and Managed.<br>&nbsp; &quot;Now We are Ready To Do it.&quot;
                                                </h5>

                                                <img alt="" class="img-fluid" src="/images/cogsworking.gif">
                                                <hr>

                                                <br>
                                                <h4 align="left">&nbsp;<b>CM Level 1: Heroic</b> <br></h4>
                                                <h5>&nbsp;"No
                                                    plan"<br>"Just Do it!"</h5>
                                                <p align="center">

                                                    <button class="btn btn-primary align-center clearfix" type="button"
                                                            data-toggle="collapse" data-target="#collapseoops"
                                                            aria-expanded="false" aria-controls="collapseoops">OOps!
                                                    </button>

                                                <div class="collapse" id="collapseoops">
                                                    <div class="container">
                                                        <div class="card text-center">
                                                            <h5 class="card-header" align="center">
                                                                No plan, be Heroic and Just Do it is CM Level 1</h5>
                                                            <div class="card-body text-center">

                                                                <a href="/pin" target="_blank"><img class="img-fluid"
                                                                                                    src="/images/cmmi%20@%20level%201.png"
                                                                                                    onmouseover="this.src='/images/danger.jpg'"
                                                                                                    onmouseout="this.src='/images/cmmi%20@%20level%201.png'"></a>
                                                                <br>
                                                                <br>
                                                                <a href="/login" target="_blank"
                                                                   title="Click OOps! now for more information on why projects fail"><img
                                                                        alt="oops" class="img-fluid"
                                                                        src="/images/oopsmall.png"></a>
                                                                <br>
                                                                <img alt="" class="img-fluid"
                                                                     src="/images/car%20drives%20off%20road%20norm.png">

                                                                <p align="left">Just for fun <a href="/realstory"
                                                                                                target="_blank">click
                                                                        here</a> for the games @ CM Level 1.
                                                                    <br> if interested click OOps! above for the 15
                                                                    reasons why projects fail at CM Level 1.
                                                                    <br> and <a href="/pin"
                                                                                title="Click here for the real reason there is chaos out there!"
                                                                                target="_blank">traditional project
                                                                        Management process often is blamed for the
                                                                        chaos</a>!?
                                                                    <br> agile methods touted as the solution but
                                                                    operated at CM Level 1 will simply add to, and bring
                                                                    about increased
                                                                    <a href="/homeviewpdf/resources/chaos-report.pdf"
                                                                       target="_blank">chaos</a>!</p>
                                                            </div>
                                                            <div class="card-footer">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                </p>
                                                <hr>

                                                <h4 align="left">&nbsp;<b>CM Level ZERO:
                                                        NOWHERE!</b></h4>
                                                <h5>No Ethics. Corruption.
                                                    <br>&quot;Killing the Goose
                                                    for its Golden Eggs."</h5>

                                                <button class="btn btn-primary align-center clearfix" type="button"
                                                        data-toggle="collapse" data-target="#collapsetoons"
                                                        aria-expanded="false" aria-controls="collapsetoons">NOWHERE!
                                                </button>

                                                <div class="collapse" id="collapsetoons">
                                                    <div class="container">
                                                        <div class="card text-center">
                                                            <h5 class="card-header" align="center"></h5>
                                                            <div class="card-body text-center">

                                                                <em>Move your mouse over the image
                                                                    directly below.</em>
                                                                <p style="text-align:center">
                                                                    <img class="img-fluid"
                                                                         src="/images/divertedresources.png"
                                                                         onmouseover="this.src='/images/corruption.png'"
                                                                         onmouseout="this.src='/images/divertedresources.png'">
                                                                    <br>

                                                                </p>

                                                            </div>

                                                            <div class="card-footer">

                                                                aesop's wisdom is
                                                                <br>2500 years old...
                                                                <br>
                                                                <img alt="" class="img-fluid"
                                                                     src="/images/goose1.jpg"><img alt=""
                                                                                                   class="img-fluid"
                                                                                                   src="/images/goose2.png">

                                                                <br>
                                                                <br>

                                                                <hr>
                                                                "annual income twenty pounds, annual expenditure
                                                                nineteen six, result happiness. annual income twenty
                                                                pounds, annual expenditure twenty pound ought and six,
                                                                result misery."

                                                                <br>&#8213; Charles Dickens, David Copperfield
                                                                <br>
                                                                <br> <img alt="" class="img-fluid"
                                                                          src="/images/sceletalcowproject.jpg">

                                                                <br>
                                                                <br>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5><strong>CMMi Dashboard for Development</strong></h5>
                                <p align="center"><i>Note: Look for <b>ML</b> on the table below.<br>this is the
                                        Capability Maturity
                                        Level.</i></p>

                                <img alt="CMMi-Dev1.3 dashboard" class="img-fluid" src="/images/cmmi-dev1.png">
                                <br>
                                <br>

                                <img alt="cmmi all" class="img-fluid" src="/images/cmmimodelsall.jpg">
                                <br>
                                <br>
                                <p><a href="/login" target="_blank">CMMi 3.1 Overview</a></p>
                                <p><a href="/login" target="_blank">CMMi 3.1 More Detailed Overview</a></p>

                                <p><a href="/login" target="_blank">CMMi 3.1 DevTools</a></p>
                                <br>
                                <br>

                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsejourney" aria-expanded="false"
                                        aria-controls="collapsejourney">CMMi
                                    <br>Your first step
                                </button>

                                <div class="collapse" id="collapsejourney">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">

                                                <p>the first step on your CMMi journey:
                                                    <br>Find pp and pMC above.
                                                    <br>then find these core processes <a href="/?slide=1"
                                                                                          target="_blank">on the pMbOK 6
                                                        dashboard</a>!
                                                    <br>and just for fun also find them
                                                    <a href="/login" target="_blank">on the scrum dashboard</a>.</p>
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>

                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsepdca" aria-expanded="false"
                                        aria-controls="collapsepdca">pDCa
                                </button>

                                <div class="collapse" id="collapsepdca">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center">pDCa is the <img class="img-fluid"
                                                                                                    alt="" height="82"
                                                                                                    src="/images/beatingheart.gif"
                                                                                                    width="60"> of
                                                CMMi<br> and the CM Model.</h5>
                                            <div class="card-body text-center">
                                                <p>Deming's plan, Do, Check, act (pDCa) cycle is the secret of Continual
                                                    service improvement to achieve quality improvements.
                                                    <br>this is tied to the concept of <a href="/login">(kaizen)</a>.
                                                </p><img alt="" class="img-fluid" src="/images/pdca_process.png">
                                                <br>
                                                <br>
                                                <p>Can you see how the image below ties back <a href="/?slide=1">to the
                                                        pMbOK 6 dashboard</a>?</p><img alt="" class="img-fluid"
                                                                                       src="/images/qualitymodels.png">

                                            </div>
                                            <div class="card-footer">
                                                Go to <a href="/?slide=8">slide #8 (iTiL)</a>. Can you see pDCa in
                                                operation?
                                                <br>Can you see that the Csi register is also the <a
                                                    href="/home/agile?slide=10">scrum backlog in slide #10</a>?
                                                <br>Find more detail about pDCa <a href="/?slide=16">in slide #16</a>.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>the people - process - Technology triad<br>Do you (can you?) "<a
                                            href="/home/removetheredbeads"
                                            target="_blank">Remove the Red beads</a>"?</strong></h5>
                                <p><i>Click the image to get the importance of this!</i></p>

                                <p align="center"><img class="img-fluid" src="/images/peopleprocesstechbeads.jpg"
                                                       onmouseover="this.src='/images/peopleprocessbottomline.png'"
                                                       onmouseout="this.src='/images/peopleprocesstechbeads.jpg'"></p>
                                <p><i>bottom line: pull the p-p-T points of the triangle
                                        outward<br>
                                        in relation to each other; improving while maintaining balance.</i></p>


                                <br>
                                <br>
                            </div>
                        </div>

                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>Do you "Mind the Gap"?<br> the V Model shows you how.</strong></h5>

                                <p align="center"><img class="img-fluid" src="/images/vmodelbevel.png"
                                                       onmouseover="this.src='/images/itilvaluecreation.jpg'"
                                                       onmouseout="this.src='/images/vmodelbevel.png'"></p>
                                <p><i>On the image above<br>find Configuration (Configuration Management (CM)),
                                        Verification
                                        (VER), Validation (VaL) and bidirectional traceability of requirements (part of
                                        REqM process).
                                        <a href="/?slide=5">Now click here</a>. Can you find CM, VER, VaL and REqM on
                                        the CMMi Dev table? What are their CM Levels?</i></p>

                                <p><i>Hover over the image below to get the importance
                                        of safety while navigating
                                        the tar pit.<br>the tar pit is where badly run software engineering projects
                                        can get bogged down and
                                        die!</i></p>
                                <a href="/login" target="_blank"
                                   title="Click the image to download the milestone Chapter by Frederick brooks.  avoid the dangers of the tarpit.  Mind the Gap!"><img
                                        alt="" class="img-fluid" src="/images/gap55wider.jpg"
                                        onmouseover="this.src='/images/tarpitstwo.jpg'"
                                        onmouseout="this.src='/images/gap55wider.jpg'"></a>
                                <!--<img class="img-fluid" src="/images/gap55wider.jpg">-->
                                <br>
                                <br>
                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsemindthegap" aria-expanded="false"
                                        aria-controls="collapsemindthegap">Mind the Gap
                                </button>

                                <div class="collapse" id="collapsemindthegap">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">
                                                <p align="left">bidirectional traceability of Requirements is at the
                                                    heart of (Requirements Management [REqM] &amp; Configuration
                                                    Management [CM]).
                                                    <br>
                                                    <br><a href="/?slide=5">Can you find REqM &amp; CM on the CMMi Dev
                                                        Dashboard? <br>What is the
                                                        Capability Maturity Level of
                                                        REqM &amp; CM?</a>
                                                    <br>
                                                    <br>What about Verification (Ver) and Validation (Val)? Can you find
                                                    these CM L3 processes?
                                                    <br>Can you see that these are all about "Minding the Gap," "step by
                                                    step" and "start, Change, stop?"
                                                    <br>( <a href="/agileisdead" target="_blank">Latest agile thinking
                                                        here agrees with this
                                                        approach (i.e. Ver and Val and CM L2 processes)</a>)
                                                    <br>
                                                    <br>Finally, can loginyou see that this side of the Gap is where you
                                                    (software developers / <a href="/?slide=8" target="_blank">iTiL
                                                        service Designers</a>) are now.
                                                    <br> in a next project phase (iteration, sprint etc.) you will move
                                                    forward with the project goal to safely release a new version of
                                                    valuable software.
                                                    <br>after uaT sign off <a href="/?slide=8" target="_blank"
                                                                              title="Click here for information on sO in pMWay's iTiL page">service
                                                        Operations</a> must take over, maintaining the working system
                                                    <br>while service strategy and service Design look at next versions
                                                    of <a href="/login" target="_blank">Working software</a>.</p>
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>
                                    <strong>iTiL 3</strong>
                                    <br>(<a href="/homesave/resources/itilfouroverview.pdf" target="_blank"
                                            title="Click here for a presentation about iTiL 4">transitioning to iTiL 4:
                                        1000 foot overview</a>)</h5>
                                <p><img alt="iTiL" class="img-fluid" src="/images/itil_v321.png"></p>
                                <p><img alt="iTiL books" class="img-fluid" src="/images/itilstageswithbooks.png"></p>

                                <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                                    "collapse" data-target="#collapseitiloverview" aria-expanded="false" aria-controls=
                                            "collapseitiloverview">iTiL - processes Overview
                                </button>

                                <div class="collapse" id="collapseitiloverview">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center">High Level Overview of the iTiL
                                                processes</h5>
                                            <div class="card-body text-center">


                                                <p><a href="/login" target="_blank"
                                                      title="Click here for the iTiL V3 processes"><img
                                                            class="img-fluid" alt="Click here for the v3 processes"
                                                            src="/images/itil3a.png"></a></p>


                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br><br>

                                <p><a href="/login" target="_blank" title="Click here for the iTiL V3 processes"><img
                                            class="img-fluid" alt="Click here for the v3 processes"
                                            src="/images/itiloverview20191217smaller.jpg"></a>


                                    <br>
                                    <!-- <a href="/homesave/resources/itil.jpg" title="Download this itil image with non-transparent background.  " target="_blank"> <img class="img-fluid" alt="itil with pain points" src="/images/itilwithpainpoints20171018.png"></a>-->

                                </p>

                                <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                                    "collapse" data-target="#collapsecsibl" aria-expanded="false" aria-controls=
                                            "collapsecsibl">iTiL, the Csi Register and the scrum backlog
                                </button>

                                <div class="collapse" id="collapsecsibl">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center">the image below explains how the Csi
                                                Register feeds the scrum backlog</h5>
                                            <div class="card-body text-center">


                                                <p align="center"><img class="img-fluid"
                                                                       src="/images/itilpainpoints.jpg"></p>

                                                <br>
                                                <br>
                                                <h1>i.e.</h1>

                                                <p align="center"><img class="img-fluid"
                                                                       src="/images/itilvaluestreams.png"
                                                                       title="Do you know what your value streams are?  Can you place them on a bCG Growth share Matrix?">
                                                </p>
                                                <br>
                                                <br>
                                                <p align="center"><img class="img-fluid" src="/images/bcg.jpg"
                                                                       title="Do you know what your value streams are?  Can you place them on a bCG Growth share Matrix?">
                                                </p>


                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5><strong>DevOps</strong></h5>

                                <p align="center">
                                    <a href="/accelerate" target="_blank"
                                       title="Click here for the 24 capabilities and way to install Devops (eat the elephant)!"><img
                                            alt="" class="img-fluid" src="/images/devopsimage.png"
                                            onmouseover="this.src='/images/devopscogs.png'"
                                            onmouseout="this.src='/images/devopsimage.png'"></a>
                                </p>

                                <p align="center">
                                    <a href="/login" target="_blank"
                                       title="Click here for the 24 capabilities and way to install Devops (eat the elephant)!"><img
                                            alt="its DevOps" class="img-fluid" src="/images/itsdevops.png"></a>
                                </p>

                                <p><i>Click the Elephant for DevOps essence!</i></p>
                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsedandd" aria-expanded="false"
                                        aria-controls="collapsedandd">Done or un-Done?
                                </button>

                                <div class="collapse" id="collapsedandd">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center">Can scrum bridge the gap?</h5>
                                            <div class="card-body text-center">

                                                <p align="center"><img alt="" class="img-fluid"
                                                                       src="/images/devopsuncertain.png"
                                                                       onmouseover="this.src='/images/devandops.png'"
                                                                       onmouseout="this.src='/images/devopsuncertain.png'"
                                                                       title="Click the image now to reduce Devops uncertainty">
                                                </p>
                                                <img alt="pO are the new RM's" class="img-fluid"
                                                     src="/images/poarenewrm.png">
                                                <br>
                                                <br>

                                                <button class="btn btn-primary align-center clearfix" type="button"
                                                        data-toggle="collapse" data-target="#collapsepmboksixone"
                                                        aria-expanded="false" aria-controls="collapsepmboksixone">pO as
                                                    new RM!
                                                </button>

                                                <div class="collapse" id="collapsepmboksixone">
                                                    <div class="container">
                                                        <div class="card text-center">
                                                            <h5 class="card-header" align="center">From Reinventing iTiL
                                                                in the age of DevOps<br>
                                                                abhinav Krishn akaiser 2019</h5>
                                                            <div class="card-body text-left" align="left">
                                                                <h5 align="left">product Owners are the New Release
                                                                    Managers</h5>
                                                                <p align="left">the release management team has been
                                                                    made partially redundant by machines. it is not
                                                                    absolute because of two reasons.</p>
                                                                <ul>
                                                                    <li>You need an owner for the entire release
                                                                        management process that cuts across both
                                                                        development and operations.
                                                                    </li>
                                                                    <li>Cognitive abilities are very much in demand to
                                                                        ensure that the release management process
                                                                        succeeds and aligns with the objectives set
                                                                        forth.
                                                                    </li>
                                                                </ul>

                                                                <p align="left">the person who manages the entire
                                                                    release from end to end is the release manager and
                                                                    is still necessary. However, the release management
                                                                    role went from being a full-time position to a
                                                                    part-time one (statistically speaking), mainly
                                                                    because of the diminished work (thanks to
                                                                    automation). Capable release managers are

                                                                <ol>
                                                                    <li>Well aware of the customer landscape, the
                                                                        requirements, and to an extent the business
                                                                        priorities
                                                                    </li>
                                                                    <li>Fully involved in the development and deployment
                                                                        processes
                                                                    </li>
                                                                    <li>understands operations and their acceptance
                                                                        criteria
                                                                    </li>
                                                                </ol>
                                                                <p align="left">the person who could do all this in the
                                                                    past was the product owner (pO), and thus that
                                                                    person is a favorite choice for a part-time release
                                                                    manager. pOs are an adequate choice mainly because
                                                                    of their closeness to the business and to the
                                                                    development and operations teams. the person was
                                                                    like a bridge between the two entities and was
                                                                    expected to keep the boat going in the most
                                                                    turbulent conditions.</p>
                                                                <br>
                                                                <p align="left">thanks abhinav (page 294)
                                                                    <br> ps <a href="/?slide=10" target="_blank">i am
                                                                        reminded by the above of the importance of the
                                                                        board
                                                                        Executive to produce products in pRiNCE2
                                                                        agile</a></p>

                                                            </div>
                                                            <div class="card-footer">

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <button class="btn btn-primary align-center clearfix" type="button"
                                                        data-toggle="collapse" data-target="#collapsevaluemodel"
                                                        aria-expanded="false" aria-controls="collapsevaluemodel">the
                                                    product Owner
                                                    <br>and
                                                    <br>scrum Value Model
                                                </button>

                                                <div class="collapse" id="collapsevaluemodel">
                                                    <div class="container">
                                                        <div class="card text-center">
                                                            <p class="card-header" align="center">Note below how value
                                                                is produced in agile's scrum method.</p>
                                                            <div class="card-body text-center">

                                                                <a href="/homeviewpdf/resources/scrumvalued.pdf"
                                                                   target="_blank"><img alt="scrum Value Model essence"
                                                                                        class="img-fluid"
                                                                                        src="/images/scrumvaluedessence.jpg"
                                                                                        title="Click the image to download a pdf"
                                                                                        onmouseover="this.src='/images/scrumvalued.jpg'"
                                                                                        onmouseout="this.src='/images/scrumvaluedessence.jpg'"></a><br>
                                                                <br>

                                                            </div>
                                                            <div class="card-footer">
                                                                <p align="center">Note above that the first 3 stages
                                                                    occur before sprints start.<br><b>WaRNiNG:</b><br>the
                                                                    product owner does not dictate what the development
                                                                    team does.<br>they (with help from the scrum Master)
                                                                    accepts user story (slices) into the sprint they can
                                                                    safely convert to DONE.<br>
                                                                    ignore this advice, and put the product Owner as
                                                                    Manager of the scrum Team and you will destroy scrum
                                                                    Method (the scrum Master who represents scrum
                                                                    quality and process improvement) and your scrum
                                                                    Team.<br>i.e. by running scrum heroically at
                                                                    Capability Maturity Level 1.</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <br>
                                                <br>

                                                <h5>i.e.</h5>
                                                <p>DevOps is <a href="/?slide=8">iTiL</a>, just empowered for speed!
                                                    <br>scrum team sprints (as an example) must be able to <a
                                                        href="/release" target="_blank">release</a>
                                                    <a href="/login" target="_blank">working software</a> faster.</p>

                                                <p>
                                                    <a href="/?slide=8"><img alt="dev ops is itil but faster!"
                                                                             class="img-fluid"
                                                                             src="/images/itilppsdevopsmodel.jpg"
                                                                             onmouseover="this.src='/images/itil.jpg'"
                                                                             onmouseout="this.src='/images/itilppsdevopsmodelsinglesource.jpg'"
                                                                             title="DevOps is iTiL, just empowered to be faster!"></a>
                                                </p>
                                                <p>DevOps/iTiL/agile/scrum etc., Goal: Release Working software
                                                    faster!</p>
                                                <p>
                                                    <a href="/login"
                                                       title="Click here and find the un-Done scrum image.  putting this DevOps/iTiL/ solution into place can remedy un-Done scrum and other scrum Dysfunctions"
                                                       target="_blank"><img alt="Release Working software Faster"
                                                                            class="img-fluid"
                                                                            src="/images/itildevopsmall.png"></a>
                                                </p>
                                                <p>Notice that for the pilots telemetry is either nominal or not!</p>
                                                <p align="center"><img class="img-fluid"
                                                                       src="/images/devopsrelease.jpg"></p>
                                                <p><a href="/login" target="_blank"
                                                      title="Click here for the 7 scrum Dysfunctions of which un-Done scrum is one">if
                                                        you can't do the above in scrum you may become un-Done!</a></p>

                                                <br>
                                                <br>
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5><strong>pRiNCE2 (agile)</strong></h5>

                                <img class="img-fluid" src="/images/prince2processmodelwithbriefcase.jpg" "=" "
                                onmouseover=" this.src='/images/prince2modelprocwhereagilehappens.png' " onmouseout="
                                this.src='/images/prince2processmodelwithbriefcase.jpg' " ">
                                <p><i>Click the image above to see where agility (with Governance) happens.<br>the image
                                        below shows how agility can introduce risk. Can you see it?</i></p>

                                <a href="/home/agile?slide=11" target="_blank"
                                   title="Click here for more on the agile Methods. the agile Manifesto section - especially project selection matrix - explains this image in more detail."><img
                                        alt="" class="img-fluid" src="/images/tradagilep2a.png"></a>
                                <p><i>Click the image above for an overview of the different agile methods</i></p>
                                <!--END OF content-->
                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>
                                    <strong>DsDM</strong>
                                </h5>

                                <img alt="DsDM Model" class="img-fluid" src="/images/dsdmorig20160712.png">
                                <br>
                                <br>

                                <p><i>the image below shows how agility can introduce risk. Can you see it?</i></p>
                                <a href="/home/agile?slide=4" target="_blank"
                                   title="Click here for more on the agile Methods. the agile Manifesto section - especially project selection matrix - explains this image in more detail."><img
                                        alt="" class="img-fluid" src="/images/tradagiledsdm.png"></a>
                                <p><i>Click the image above for an overview of the different agile methods</i></p>


                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>scrum</strong>
                                </h5>

                                <br><a href="/home/scrumsixmins" target="_blank"> <img class="img-fluid"
                                                                                       src="/images/scruminsixmins.png"
                                                                                       title="scrum in Just six Minutes"></a><br>
                                <a href="/scrum" target="_blank"
                                   title="Click the image to go to an overfiew of scrum method and its process.  if you are learning scrum these form an overview of what you need to know."><img
                                        alt="sprint with pp and pMC" class="img-fluid"
                                        src="/images/scrumprocessswirl.jpg">
                                    <br>

                                    <img class="img-fluid" src="/images/scrumdashnochapters.png"
                                         title="From the scrum body of Knowledge 3rd edition"></a>
                                <br>


                                <br>

                                <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                                    "collapse" data-target="#collapsevaluemodelessence" aria-expanded="false"
                                        aria-controls=
                                            "collapsevaluemodelessence">the scrum Essence <br>(for Capability Maturity
                                    Level 2+)
                                </button>

                                <div class="collapse" id="collapsevaluemodelessence">
                                    <div class="container">
                                        <div class="card text-center">
                                            <p class="card-header" align="center">the Essence of scrum @ Capability
                                                Maturity Level 2+</p>
                                            <div class="card-body text-center">


                                                <a href="/homeviewpdf/resources/scrumvalued.pdf" target="_blank"><img
                                                        alt="scrum Value Model essence" class="img-fluid"
                                                        src="/images/scrumvaluedessence.jpg"
                                                        title="Click the image to download a pdf"
                                                        onmouseover="this.src='/images/scrumvalued.jpg'"
                                                        onmouseout="this.src='/images/scrumvaluedessence.jpg'"></a><br>


                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <p><i>the image below shows how agility can introduce risk. Can you see it?</i></p>
                                <a href="/home/agile?slide=10" target="_blank"
                                   title="Click here for more on the agile methods. the agile Manifesto section - especially project selection matrix - explains this image in more detail."><img
                                        alt="" class="img-fluid" src="/images/tradagilescrum.png"></a>
                                <p><i>Click the image above for an overview of the different agile methods</i></p>


                                <br>
                                <br>
                            </div>
                        </div>
                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>scaled agile framework (saFe)</strong>
                                </h5>

                                <p>
                                    <a href="/home/safe" target="_blank"
                                       title="Click the image for a short video about safe"> <img class="img-fluid"
                                                                                                  src="/images/safe.png"
                                        "=" " onmouseover=" this.src='/images/safeart.png' " onmouseout="
                                        this.src='/images/safe.png' " "></a>
                                    Click the image above for a short video on saFe. </p>

                                <br>

                                <h3>bottom line:</h3>
                                <p><b><i>if your scrums are not <a href="/scrumvalued" target="_blank">releasing
                                                valuable working software
                                                regularly</a>;<br>then saFe <br>(as with the problems [<a
                                                href="/homeviewpdf/resources/chaos-report.pdf"
                                                target="_blank">and chaos</a>] associated with traditional project
                                            management)<br>
                                            <a href="/pin" target="_blank">if badly run at CM level 1</a><br>can be just
                                            as <a href="	/home/safeisunsafe"
                                                  target="_blank"><u>unsafe!</u></a></i></b>
                                </p>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>

                                    <strong>people CMM</strong>

                                </h5>

                                <img alt="" class="img-fluid" src="/images/pcmmoverviewbevelled.png">
                                <br>
                                <br>

                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>
                                    <strong>Cobit 5</strong>
                                </h5>

                                <img alt="" class="img-fluid" src="/images/11scobitprocessreferencemodel.png">
                                <br>
                                <br>
                                <button class="btn btn-primary align-center clearfix" type="button"
                                        data-toggle="collapse" data-target="#collapsecobits" aria-expanded="false"
                                        aria-controls="collapsecobits">CObiT
                                </button>

                                <div class="collapse" id="collapsecobits">
                                    <div class="container">
                                        <div class="card text-center">
                                            <h5 class="card-header" align="center"></h5>
                                            <div class="card-body text-center">
                                                <h5>Control objectives in business and iT</h5>
                                                <p align="left">it is quite a challenge to install CObiT.
                                                    <br> Guess what. its easier to install that you realize.</p>
                                                <p align="left">Can you find bai01 Manage programs and projects?</p>
                                                <p align="left">thinking back to the <a href="/home/index?slide=3">strategy
                                                        Wall slide #3</a> can you find apO02?
                                                    <br> What about the <a href="/home/index?slide=8">iTiL slide #8</a>
                                                    (apO03, bai04, bai06 etc.)?</p>
                                                <p align="left">as with tailoring the pMbOK processes (and other method
                                                    processes), Cobit needs to be implemented systematically so that it
                                                    leverages off installed, operational and stable CM Model
                                                    processes.</p>
                                                <br>i.e.
                                                <img alt="eat the elephant" class="img-fluid"
                                                     src="/images/elephant_one_bite.png">
                                                <br>
                                                <br>
                                                <p align="center">systematically installing the essence of the previous
                                                    slides
                                                    <br> (in bite sized and digestible chunks)
                                                    <br>means Cobit is now also installed!</p>
                                            </div>
                                            <div class="card-footer">

                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <br>
                                <br>
                            </div>
                        </div>


                        <div class="carousel-item" align="center">
                            <div class="container" style="max-width:70%">
                                <h5>
                                    <strong>pLaN DO CHECK aCT</strong> <br>(pDCa)</h5>
                                <p align="center">the image below explains why
                                    <br>&quot;Just Do it&quot; at CM L1 is really a bad idea!</p>

                                <p class="ctr"><img alt="" class="img-fluid" src="/images/nopdcacycle.jpg"></p>

                                <br>

                                <br>
                                <br>

                            </div>
                        </div>

                    </div>
                </div>

                <div class="carousel-item " align="center">
                    <div class="container" style="max-width:70%">
                        <br>
                        <br>

                    </div>
                </div>

                <a class="carousel-control-prev" href="#mycarousel" role="button" data-slide="prev">
                    <i class="fas fa-lg fa-chevron-left" style="color:black"></i>
                    <span class="sr-only">previous</span>
                </a>
                <a class="carousel-control-next" href="#mycarousel" role="button" data-slide="next">
                    <i class="fas fa-lg fa-chevron-right" style="color:black"></i>

                    <span class="sr-only">Next</span>
                </a>
                <br>

            </div>
            <div class="card-footer customcolorwhite">
                <p align="center">
                    <a href="/?slide=2" target="_blank"
                       title="Click here to position the dashboard in a greater scheme, &quot;connecting the dots&quot; below"><img
                            alt="" class="img-fluid" src="/images/canyouconnectthedotssmall.png"></a></p>

            </div>
        </div>
    </div>
    </div>


    <p align="center">
        <img alt="" class="img-fluid" src="/images/cmltwoplus.png"><br><br>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="{{ asset('itilfouroverview/index.html') }}"
                                                                       target="_blank"
                                                                       title="need some ideas on how to do this?"><img
                alt="presentation icon" title="need a high level presenation of ideas on how to do the above?"
                src="/images/presentationicon.png"></a><br>
        <!---&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="/homeviewpdf/resources/itilfouroverview.pdf" target="_blank" title="view presentation in pdf"><img alt="presentation icon" title="view a summary of the above presentation in pdf" target src="/images/pdf-iconlarger.png"></a><br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;accessible iT strategy?-->
    </p>


    <div align="center">
        <p align="center">Click presentation above for a high level overview and (if interested)<br>dive into the
            problems discussed below and solve them</p>
        <!--<img alt="dive in" title="Click the button below" class="img-fluid" src="/images/divein.png">-->
        <buttontoilet class="wrap btn btn-primary align-center clearfix" type="button" data-toggle="collapse"
                      data-target="#collapsevixen" aria-expanded="false" aria-controls="collapsevixen">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Wagile,
            Fragile, aino&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(TpM
            & apM @ CML1)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;etc.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        </buttontoilet>

        <div class="collapse" id="collapsevixen">
            <div class="container">
                <div class="card text-center">
                    <h5 class="card-header" align="center">the classic "monkey trap" helps to illustrate the problem of
                        TpM and apM (Wagile, Fragile and aino) etc., run as a flawed project management system; without
                        sufficient understanding of the processes needed for successful application for quality at
                        Capability Maturity Level 2+</h5>
                    <div class="card-body text-center">


                        <img alt="Monkey trap" class="img-fluid" src="/images/Monkey-trap.png">

                        <p>i.e. No <a href="https://www.pmway.co.za/images/smart.jpg" class="img-fluid" target="_blank"><u>sMart
                                    requirements</u></a> identified and no accurate planning and monitoring and control,
                            rather
                            extolling and pushing (driving heroic "just do it" behavior) to get more out of (trying to
                            pull results) from the system than is possible (for resources / time allocated / clarity
                            about requirements in respect of complicated solutions required). this lack of clear and
                            agreed <b>REquiRemENTs (REqM)</b> and insufficient / inaccurate <b>pROJECT pLaNNiNG (pp)</b>
                            and <b>pROJECT MONiTORiNG aND CONtrol (pMC)</b> means the team are operating at Capability
                            Maturity Level 1.</p>
                        <br>

                        <button class="btn btn-primary align-center " type="button" data-toggle=
                            "collapse" data-target="#collapsepmboksafety" aria-expanded="false" aria-controls=
                                    "collapsepmboksafety">safety Culture
                        </button>

                        <div class="collapse" id="collapsepmboksafety">
                            <div class="container">
                                <div class="card text-center">
                                    <h5 class="card-header" align="center">Westrum's Typology of Organization
                                        Culture</h5>
                                    <div class="card-body text-center">

                                        <p>the book accelerate refers to the Westrum Typology of Organizational Culture.<br>accelerate
                                            (and iTiL etc.) state that Generative behavior on the right of the model is
                                            required for success in agile and DevOps.<br>iTiL 4 calls this a "safety
                                            culture." the "safety culture" is needed for teams to align for agility and
                                            find solutions which approach may not be understood or tolerated in the
                                            bureucratic and pathelogical Organizational Cultures of the model.</p>
                                        <br>
                                        <img alt="" class="img-fluid" src="/images/westrum.png"></p>
                                        <p>i.e. With Westrum in mind, Where would you pin your Oranizational Culture to
                                            be at? pathalogical, bureaucratic or Open Minded and Generative.</p>
                                        <p align="left"><a href="/pin"
                                                           title="Click the pin to pin down your Organizational Culture.  i.e. what Organizational Culture do you have where you work!"><img
                                                    id="pinthree" class="img-fluid" style="z-index:100"
                                                    src="/images/pinlarge.png" alt="pin"></a></p>
                                    </div>
                                    <div class="card-footer">

                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>
                        <br>

                        <h3>the Monkey trap above. Do you really want to get free?</h3>
                        <p align="center">along with <a href="https://www.pmway.co.za/images/smart.jpg"
                                                        class="img-fluid" target="_blank"><u>sMart REqM's</u></a>: Find
                            the CML2 processes <a href="/cmmidevdash" target=_blank"><u>project planning (pp) and
                                    project Monitoring and Control (pMC)</u></a><br>then<br><b>
                                <large>to set scrum (agile) free</large>
                            </b><br>it's simply<br><a href="https://www.pmway.co.za/images/scrumsafelymin.pdf"
                                                      target="_blank"><u><b>ONE</b></u></a>&nbsp;&nbsp;<a
                                href="cv/images/projects/project-21.jpg" target="_blank"><u><b>TWO</b></u></a>&nbsp;&nbsp;<a
                                href="/images/horserace.jpg" target="_blank"><u><b>thrEE</b></u></a></p>


                        <br>

                        <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                            "collapse" data-target="#collapsepmbokdis" aria-expanded="false" aria-controls=
                                    "collapsepmbokdis">the 7 scrum Dysfunctions<br>and how to fix these
                        </button>

                        <div class="collapse" id="collapsepmbokdis">
                            <div class="container">
                                <div class="card text-center">
                                    <h5 class="card-header" align="center">the seven scrum Dysfunctions and Root Cause
                                        analysis</h5>
                                    <div class="card-body text-center">
                                        <p><a href="/scrumrca" target="_blank"><u>Click here</u></a> for the 7 scrum
                                            dysfunctions (and using Root Cause analysis (picking out the red beads
                                            explained below) etc.) give an idea of how to improve quality in the scrum
                                            (agile) project management system<br><i>- from Mastering professional scrum
                                                (2019) by stephanie Ockerman and simon Reindl.<br>Note: some links in
                                                this download are dependant on pmway.hopto.org being up. i.e. see i on
                                                menu above.</i></p>
                                        <p>Run optimally a scrum team should be able to release working software in a 2
                                            week sprint. then (demo's approved by the product Owner) <b>they (the
                                                willing workers) have succeeded</b> and the goals for the team are reset
                                            during next sprint planning ceremony. scrum Master's role is to ensure a
                                            safety culture, productive team, process improvement from CM L2 (and CML2+
                                            where possible) and good governance!
                                    </div>
                                    <div class="card-footer">


                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <br>
                        <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                            "collapse" data-target="#collapsetpmapm" aria-expanded="false" aria-controls=
                                    "collapsetpmapm">TpM vs apM<br>in 2 minutes
                        </button>

                        <div class="collapse" id="collapsetpmapm">
                            <div class="container">
                                <div class="card text-center">
                                    <h5 class="card-header" align="center">TpM vs apM essence in 2 minutes</h5>
                                    <div class="card-body text-center">
                                        <p>Note that <a href="https://www.pmway.co.za/images/pmbok5gate.png"
                                                        target="_blank"><u><b>traditional project Management</b></u></a>
                                            (TpM)'s <a href="https://www.pmway.co.za/images/pmbokepm.jpg"
                                                       target="_blank"><u><b>24 planning processes</b></u></a> (just
                                            under half of the total processes for the pMbOK are planning processes!) are
                                            replaced in agile project Management (apM) / scrum by user stories! these
                                            must be approved as delivered each sprint by the product Owner or the team
                                            are operating at Capability Maturity Level 1. and the minute a sprint is
                                            approved the team have finished that race successfully (they are operating
                                            at CM LEvel 2+)!</p>
                                    </div>
                                    <div class="card-footer">

                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>
                        <br>

                        <p>Deming's Red bead Experiment goes a long way to clearly illustrate the causes and solutions
                            for the "monkey trap" problem above. <br>Find this experiment on YouTube (<i>or watch a
                                pMWay selected video from YouTube below</i>). Deming is the father of the Capability
                            Maturity Model (CMMi) we are using <a href="/cmmidevdash" target=_blank"><u>here</u></a>
                            which is the output of the <a href="https://www.sei.cmu.edu/" target="_blank"><u>software
                                    Engineering institute at Carnegie Mellon university</u></a>.</p>
                        <h3>Here is some more of Deming's wisdom:</h3>
                        <p align="center"><img class="img-fluid" src="/images/demingoneessence.jpg" alt="Deming quotes"><br><img
                                class="img-fluid" src="/images/demingtwoessence.jpg" alt="Deming essence"><br><img
                                class="img-fluid" src="/images/demingthreeessence.jpg" alt="Deming essence">
                    </div>


                    <div class="container" align="center">
                        <h5>the Red bead Experiment</h5>
                        <video controls poster="/images/redbeadremoved.png" width="400" height="400">
                            <source src="/ablelvids/redbeadexperiment/redbeadexperiment.mp4" type="video/mp4">

                        </video>


                        <br>

                        <h5>solution:<br>if your scrum sprints are not producing approved value then Executives<br><b>YOu
                                NEED TO piCK OuT / RemOVE / EaT thE RED bEaDs!</b></h5>
                        <p align="center"><img class="img-fluid" src="/images/eat.png"
                                               alt="Executive action Team: EaT the Red beads"></p>
                        <p>i.e. install scrum (or other TpM or apM) processes (DevOps etc., processes) that allow the
                            method to operate correctly / <br>remove noise and obstacles (exhortations etc.) that is
                            getting in the way.<br>
                            and EaT (Executive action Team) the Red beads!</p>
                        <br>


                        <button class="btn btn-primary align-center clearfix" type="button" data-toggle=
                            "collapse" data-target="#collapsepmbokcm" aria-expanded="false" aria-controls=
                                    "collapsepmbokcm">FOR FuN: CapabiliTY MaTuRiTY LEVEL ONE
                        </button>

                        <div class="collapse" id="collapsepmbokcm">
                            <div class="container">
                                <div class="card text-center">
                                    <h5 class="card-header" align="center">the image below explains the problems
                                        typically found at Capability Maturity Level 1.</h5>
                                    <div class="card-body text-center">
                                        <p align="center"><img class="img-fluid" src="/images/cml1.png"
                                                               alt="For fun Capability Maturity Level 1"></p>


                                        <br>


                                        <p>time to up your game stats?</p>
                                        <p align="center"><img class="img-fluid" src="/images/cm.png"
                                                               alt="How do you want to be remembered"><br>the Capability
                                            Maturity model above is a simplified version <a href="/cmmidevdash"
                                                                                            target=_blank"><u>of the one
                                                    found here</u></a></p></div>
                                    <br>
                                    <br>
                                    <p align="left"><a href="/pin"
                                                       title="Click the pin to pin down to your Capability Maturity level.  is it CM L1, L2, L3 etc.  i.e. what processes do you have control over. bottom line: Focus on the process and not the outcome of the process!  if you cannot describe what you are doing as a process you do not know what you are doing!"><img
                                                id="pintwo" class="img-fluid" style="z-index:100"
                                                src="/images/pinlarge.png" alt="pin"></a></p>

                                    <p align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i>Finally (just for fun)
                                            click the red pin now if you want to do the Capability Maturity self
                                            assessment.</i></p>


                                </div>

                            </div>
                        </div>
                    </div>
                    <br><br>
                </div>
            </div>
        </div>

        <br><br>
    </div>
    <script>
        $(document).ready(function () {
            function qs(key) {
                key = key.replace(/[*+?^$.\[\]{}()|\\\/]/g, "\\$&"); // escape RegEx meta chars
                var match = location.search.match(new RegExp("[?&]" + key + "=([^&]+)(&|$)"));
                var slide = match && decodeURIComponent(match[1].replace(/\+/g, " "));
                if (Math.floor(slide) == slide && $.isNumeric(slide)) {
                    $('#collapseopencarousel').collapse('show');
                    $('html, body').animate({scrollTop: $("#collapseopencarousel").offset().top}, 1000);
                    return parseInt(slide);
                } else return 0;
            }

            $('#mycarousel').carousel((qs('slide')) - 1);
            $("#pin, #pintwo, #steps").draggable({revert: false});
            $("#target, #targetforladder").droppable({
                greedy: true,
                tolerance: 'touch',
                drop: function (event, ui) {
                    ui.draggable.draggable('option', 'revert', true);
                    $(this).css({
                        'background-color': '#94be0f',
                        'border': '3px solid navy',
                        'display': 'inline-block'
                    });
                    alert("awesome! Now move the pin out of the way and click the target underneath to see the processes your have mastered! Remember Demings advice: Work on the process, not the outcome of the process! ");
                }
            });
            $('.wrap.btn.btn-primary').on('click', function (event) {
                event.stopPropagation();
            });
        });


    </script>

    @include('partials.footer', ['siteSettings' => $siteSettings])
</homepage>
