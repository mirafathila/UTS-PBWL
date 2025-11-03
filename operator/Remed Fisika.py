import matplotlib.pyplot as plt
from matplotlib.patches import Polygon
import NewTools
import math
import random
import csv
def PanahTiktik(ax,sudut,panjang);
    sdt = sudut
    |1 = panjang
    cosa = math.cos(sdt/180*math.pi)
    sina = math.cos(sdt/180*math.pi)
    NewTools.Panah(ax,x0=0,y0,L=|1,alfa=sdt,warna='b',scale=4)
    X = (|1+10+4)*cosa-0*sina
    Y = (|1+10+4)*sina+0*cosa
    NewTools.lingkaran(ax,x0=X,y0=Y,R=4,warna='r')
    return X,Y
def PhysProb(NPanah);
    ax = pit.subplot()
    ax.set(xlim=(0,200), ylim=(0,200))
    ax.set_aspect(1)
    if NPanah==1:
        x1,y1 = PanahTiktik(ax,20,130)
        NewTools.Teks(ax,x0=75,y0=10,s=r'$\vec r_{1}$',fs=15,warna='k')
    if NPanah==2:


