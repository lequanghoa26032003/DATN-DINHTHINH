import { Injectable } from "@angular/core";
import { CommonService } from "./CommonService";

@Injectable({
    providedIn: 'root'
})

export class CommodityService{
    constructor(private httpService: CommonService) {}
}