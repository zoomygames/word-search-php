<?php

declare(strict_types=1);

namespace ZoomyGames\WordSearch;

/**
 * Words that should not turn up by chance on a sheet for children: English and common Spanish.
 * Every letter is moved on by one, so nobody has to read them here.
 */
final class Blocklist
{
    private const SHIFTED = 'apssb baa bjet bobm bovt bstf btt cbmmtbdl cboh cetn cffs cjdi cjudi cmppe cmpxkpc cpmmpdl cpmvep '
        . 'cpnc cpofs cppc ctuse cudi cvn cvuu dbcspo dbdb dbhbeb dbhbs dbqvmmp dbsbkp dijohb dijohpo dijol '
        . 'dipdib divdib dmju dpdbjof dpdl dphfs dpkpo dpl dpodib dpoepn dpop dppo dsbdl dsbq dvmfsp dvmp dvn '
        . 'dvou ebhp ebno edl efbe efbui efnpo efwjm ejdl ejf ejl ejmep esphb esvh esvol evnc evnnz ezlf '
        . 'fkbdvmbu fsfdujpo fspujd gbh gbsu gbu gdl gdvl ggt gpmmbs gvd gvl gvr hbokb hbz hjo hpe hpmgb '
        . 'hpopssfb hppl hpsf hsjohp hspqf hvbssb hvo iboekpc ibuf ifmm ifspjo ijumfs ipf ipnp ipplfs ipsf '
        . 'ipsoz iptujb ivfwpo jejpu jncfdjm jodfm jodftu jokvo jtjt kbq kfsl kfx kjaa kjibe kpef ljlf ljmm lll '
        . 'lmbo lopc lvou lzt mfacp mftcp mnbp mptfs mte mvtu mzodi nbmqbsjep nbnbeb nbnpo nbsjdb nbsjdpo '
        . 'nbtuvscbu nbubs nfbs nfui njfseb njmg npgp npkpo npmftu npspo npuifsg nvfsuf nvsefs obaj obdp oblfe '
        . 'obmhb ofhsb ofhsp ohs ojh opptf otgx ovef ovu pngh pqjvn pshbtn pshz qblj qbopdib qboujft qbouz '
        . 'qfdlfs qfep qff qfmpuvep qfoefkb qfoefkp qfojt qfssb qfsw qjkb qjnq qjodif qjohb qjtt qjup qpmmb qpp '
        . 'qpso qsjdl qvcf qvcjd qvlf qvofub qvttz qvtz qvub qvup rvffs sbnfsb sbqf sbqjoh sbqjtu svn tbubo '
        . 'tdspu tfnfo tfy tibh tiju tippu tiu tjnq tmbh tmbwf tmvu tnvu tpc tpepn tqba tqbol tqbtujd tqfsn '
        . 'tqjd tubc tugv tusjq tuvqje tvdl tvebdb tvjdjef txbtujlb ubsbep ubse ufssps uftujdm ufub uipu uju '
        . 'uplf upoub upoup usbnq usbooz uvse uxbu vhmz vsjof wbh wbqf wfsevhp wfshb wjbhsb wjcsbups wjpmbs '
        . 'wpelb wpnju wvmwb xbol xffe xfjofs xfucbdl xjof xph xpq xug yyy';

    /** @return list<string> in capital letters */
    public static function words(): array
    {
        return explode(' ', strtr(self::SHIFTED, 'bcdefghijklmnopqrstuvwxyza', 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'));
    }
}
